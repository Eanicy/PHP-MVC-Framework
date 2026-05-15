<?php
declare(strict_types=1);

namespace Core;

use Core\Container\Container;
use Core\Database\Connection;
use Core\Database\DatabaseDriver;
use Core\Database\Drivers\MySQLDriver;
use Core\Database\Drivers\SQLiteDriver;
use Core\Http\Dispatcher;
use Core\Http\Request;
use Core\Http\Response;
use Core\Http\Router;
use Core\View\Engine;
use Throwable;

final class Application
{
    public readonly Container $container;
    public readonly Router $router;

    public function __construct(public readonly string $basePath)
    {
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

    private function registerCoreBindings(): void
    {
        $this->container->instance(self::class, $this);
        $this->container->instance(Router::class, $this->router);

        $dbConfig  = require $this->basePath . '/config/database.php';
        $appConfig = require $this->basePath . '/config/app.php';

        
        $this->container->singleton(DatabaseDriver::class, function () use ($dbConfig): DatabaseDriver {
            return match ($dbConfig['default']) {
                'mysql'  => new MySQLDriver(),
                'sqlite' => new SQLiteDriver(),
            };
        });

        $this->container->singleton(Connection::class, function (Container $c) use ($dbConfig): Connection {
            $driver = $c->make(DatabaseDriver::class);
            $cfg    = $dbConfig['connections'][$dbConfig['default']];
            return new Connection($driver, $cfg);
        });

        $this->container->singleton(Engine::class, fn() => new Engine(
            viewPath: $this->basePath . '/app/Views',
            globals:  ['app' => $appConfig],
        ));

        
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

    public function run(): void
    {
        try {
            $request = Request::capture();
            ['route' => $route, 'params' => $params] = $this->router->resolve($request);
            $request->setRouteParams($params);

            $dispatcher = new Dispatcher($this->container);
            $dispatcher->dispatch($route, $request)->send();
        } catch (Throwable $e) {
            $status = $e->getCode() >= 400 && $e->getCode() < 600 ? (int) $e->getCode() : 500;
            $msg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            Response::html("<h1>Error $status</h1><pre>$msg</pre>", $status)->send();
        }
    }
}
