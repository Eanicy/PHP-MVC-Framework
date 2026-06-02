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
    // Shared dependency container; controllers and framework services are resolved from here.
    public Container $container;
    // Router filled by routes/web.php and used during run() to match the current request.
    public Router $router;
    // Absolute project root; used to load config, routes, views, and schema files.
    public string $basePath;

    public function __construct(string $basePath)
    {
        // Store the project root passed from public/index.php.
        $this->basePath  = $basePath;
        // Build an empty container that registerCoreBindings() will fill with services.
        $this->container = new Container();
        // Build an empty router that loadRoutes() will fill with route definitions.
        $this->router    = new Router();
    }

    // Called by public/index.php to create a fully configured application before run().
    public static function boot(string $basePath): self
    {
        // Construct the application object.
        $app = new self($basePath);
        // Register container services such as the database connection, view engine, and migrator.
        $app->registerCoreBindings();
        // Load routes/web.php so browser URLs map to controller methods.
        $app->loadRoutes();
        // Return the ready-to-run application instance to the front controller.
        return $app;
    }

    // Handles one HTTP request from capture to response; public/index.php calls this once per request.
    public function run(): void
    {
        try {
            // Resolve the migrator from the container so the database table exists before controllers query it.
            $migrator = $this->container->resolve(Migrator::class);
            // Create and seed the table on first run; later requests skip once the table exists.
            $migrator->ensureMigrated();

            // Convert PHP superglobals into a Request object used by router and controllers.
            $request = Request::capture();

            // Ask the router to find the matching Route and extract path parameters like {id}.
            $resolved = $this->router->resolve($request);
            // The matched Route contains the controller class and method to call.
            $route    = $resolved['route'];
            // Route parameters are passed to controller method arguments by name.
            $params   = $resolved['params'];

            // Store route parameters on the Request so Dispatcher can read them later.
            $request->setRouteParams($params);

            // Dispatcher turns a Route into an actual controller method call.
            $dispatcher = new Dispatcher($this->container);
            // The controller returns a Response, usually after rendering a view.
            $response   = $dispatcher->dispatch($route, $request);

            // Send HTTP status, headers, and body to the browser.
            $response->send();
        } catch (Throwable $e) {
            // Keep only real HTTP error codes; other exception codes become a 500 response.
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? (int) $code : 500;

            // Escape the exception message before placing it in HTML output.
            $safeMessage = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            // Build a small diagnostic page for development.
            $errorHtml   = "<h1>Error $status</h1><pre>$safeMessage</pre>";

            // Wrap the error page in a Response and send it immediately.
            Response::html($errorHtml, $status)->send();
        }
    }

    // Defines services the container knows how to build; called during Application::boot().
    private function registerCoreBindings(): void
    {
        // Store the current Application instance so any class can ask for it if needed.
        $this->container->instance(self::class, $this);
        // Store the Router instance already owned by the Application.
        $this->container->instance(Router::class, $this->router);

        // Load database settings used by the DatabaseDriver and Connection factories below.
        $databaseConfig = require $this->basePath . '/config/database.php';
        // Load app settings passed into the view engine as global template data.
        $appConfig      = require $this->basePath . '/config/app.php';

        // Bind DatabaseDriver so Connection can ask for the active driver without knowing the config file.
        $this->container->singleton(
            DatabaseDriver::class,
            function () use ($databaseConfig): DatabaseDriver {
                // Read the configured connection name, such as sqlite or mysql.
                $driverName = $databaseConfig['default'];

                // PHP 8 match selects the driver implementation and fails early for unknown names.
                return match ($driverName) {
                    'mysql'  => new MySQLDriver(),
                    'sqlite' => new SQLiteDriver(),
                    default  => throw new \RuntimeException("Unknown database driver: $driverName"),
                };
            }
        );

        // Bind Connection as a singleton because all models should share one lazy PDO wrapper per request.
        $this->container->singleton(
            Connection::class,
            function (Container $container) use ($databaseConfig): Connection {
                // Resolve the DatabaseDriver factory above.
                $driver           = $container->resolve(DatabaseDriver::class);
                // Pull only the config block for the selected default connection.
                $connectionConfig = $databaseConfig['connections'][$databaseConfig['default']];

                // Return the connection wrapper used by models, query builders, and the migrator.
                return new Connection($driver, $connectionConfig);
            }
        );

        // Capture base path so the Engine can locate app/Views no matter where PHP was launched from.
        $basePath = $this->basePath;
        // Bind the view engine as a singleton; controllers receive it through constructor injection.
        $this->container->singleton(
            Engine::class,
            function () use ($basePath, $appConfig): Engine {
                // Templates are addressed as names like contacts.index under app/Views.
                $viewPath = $basePath . '/app/Views';
                // Globals are extracted into every template; $app is used by layouts and home.php.
                $globals  = ['app' => $appConfig];
                // Return the renderer used by controllers to produce HTML.
                return new Engine($viewPath, $globals);
            }
        );

        // Bind the migrator so run() can ensure the contacts table exists before routing the request.
        $this->container->singleton(
            Migrator::class,
            function (Container $container) use ($basePath): Migrator {
                // Reuse the shared database connection.
                $connection = $container->resolve(Connection::class);
                // The schema file describes the table and seed data.
                $schemaPath = $basePath . '/database/schema.php';
                // Return the migrator called at the top of run().
                return new Migrator($connection, $schemaPath);
            }
        );

        // Load app-specific interface-to-class bindings, such as repositories used by controllers.
        $bindings = require $this->basePath . '/config/bindings.php';
        // Register each binding so constructor injection can resolve interfaces.
        foreach ($bindings as $abstract => $concrete) {
            $this->container->bind($abstract, $concrete);
        }
    }

    // Loads route definitions into the Router; called by Application::boot().
    private function loadRoutes(): void
    {
        // Expose $router to routes/web.php so that file can call $router->get(), post(), put(), and delete().
        $router = $this->router;
        // The required file appends routes to the router instance above.
        require $this->basePath . '/routes/web.php';
    }
}
