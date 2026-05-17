<?php
declare(strict_types=1);

namespace Core;

use Core\Container\Container;
use Core\Database\Connection;
use Core\Database\DatabaseDriver;
use Core\Database\Drivers\MySQLDriver;
use Core\Database\Drivers\SQLiteDriver;
use Core\Database\Migrator;
use Core\Http\Dispatcher;
use Core\Http\Request;
use Core\Http\Response;
use Core\Http\Router;
use Core\View\Engine;
use Throwable;

class Application
{
    public Container $container;
    public Router $router;
    public string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath  = $basePath;
        $this->container = new Container();
        $this->router    = new Router();
    }

    

    public static function boot(string $basePath): self
    {
        $app = new self($basePath);
        $app->registerCoreBindings();
        $app->loadRoutes();
        return $app;
    }

    

    public function run(): void
    {
        try {
            
            
            $migrator = $this->container->resolve(Migrator::class);
            $migrator->ensureMigrated();

            $request = Request::capture();

            $resolved = $this->router->resolve($request);
            $route    = $resolved['route'];
            $params   = $resolved['params'];

            $request->setRouteParams($params);

            $dispatcher = new Dispatcher($this->container);
            $response   = $dispatcher->dispatch($route, $request);

            $response->send();
        } catch (Throwable $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? (int) $code : 500;

            $safeMessage = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            $errorHtml   = "<h1>Error $status</h1><pre>$safeMessage</pre>";

            Response::html($errorHtml, $status)->send();
        }
    }

    

    

    private function registerCoreBindings(): void
    {
        
        $this->container->instance(self::class, $this);
        $this->container->instance(Router::class, $this->router);

        $databaseConfig = require $this->basePath . '/config/database.php';
        $appConfig      = require $this->basePath . '/config/app.php';

        
        $this->container->singleton(
            DatabaseDriver::class,
            function () use ($databaseConfig): DatabaseDriver {
                $driverName = $databaseConfig['default'];

                if ($driverName === 'mysql') {
                    return new MySQLDriver();
                }
                if ($driverName === 'sqlite') {
                    return new SQLiteDriver();
                }

                throw new \RuntimeException(
                    "Unknown database driver: $driverName"
                );
            }
        );

        
        
        $this->container->singleton(
            Connection::class,
            function (Container $container) use ($databaseConfig): Connection {
                $driver           = $container->resolve(DatabaseDriver::class);
                $connectionConfig = $databaseConfig['connections'][$databaseConfig['default']];

                return new Connection($driver, $connectionConfig);
            }
        );

        
        $basePath = $this->basePath;
        $this->container->singleton(
            Engine::class,
            function () use ($basePath, $appConfig): Engine {
                $viewPath = $basePath . '/app/Views';
                $globals  = ['app' => $appConfig];
                return new Engine($viewPath, $globals);
            }
        );

        
        $this->container->singleton(
            Migrator::class,
            function (Container $container) use ($basePath): Migrator {
                $connection = $container->resolve(Connection::class);
                $schemaPath = $basePath . '/database/schema.php';
                return new Migrator($connection, $schemaPath);
            }
        );

        
        $bindings = require $this->basePath . '/config/bindings.php';
        foreach ($bindings as $abstract => $concrete) {
            $this->container->bind($abstract, $concrete);
        }
    }

    

    private function loadRoutes(): void
    {
        
        $router = $this->router;
        require $this->basePath . '/routes/web.php';
    }
}
