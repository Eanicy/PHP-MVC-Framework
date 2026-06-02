<?php
declare(strict_types=1);

namespace Core\Http;

use RuntimeException;

class Router
{
    // Ordered list of Route objects; routes/web.php fills this through get/post/put/delete helpers.
    private array $routes;

    public function __construct()
    {
        // Start empty so Application::loadRoutes() can register the route table.
        $this->routes = [];
    }

    // Shared route registration method used by get(), post(), put(), and delete().
    public function register(HttpMethod $method, string $uri, array $action): Route
    {
        // Create the route object that knows how to match this URI and method.
        $route = new Route($method, $uri, $action);
        // Append it to the route list in declaration order.
        $this->routes[] = $route;
        // Return the route in case callers want to extend it later.
        return $route;
    }

    // Registers a GET route; called in routes/web.php for pages and links.
    public function get(string $uri, array $action): Route
    {
        // Delegate to register() with the GET enum case.
        return $this->register(HttpMethod::GET, $uri, $action);
    }

    // Registers a POST route; called in routes/web.php for create-form submissions.
    public function post(string $uri, array $action): Route
    {
        // Delegate to register() with the POST enum case.
        return $this->register(HttpMethod::POST, $uri, $action);
    }

    // Registers a PUT route; reached by HTML forms that send _method=PUT.
    public function put(string $uri, array $action): Route
    {
        // Delegate to register() with the PUT enum case.
        return $this->register(HttpMethod::PUT, $uri, $action);
    }

    // Registers a DELETE route; reached by HTML forms that send _method=DELETE.
    public function delete(string $uri, array $action): Route
    {
        // Delegate to register() with the DELETE enum case.
        return $this->register(HttpMethod::DELETE, $uri, $action);
    }

    // Called by Application::run() to find the route for the current Request.
    public function resolve(Request $request): array
    {
        // Test each registered route until the first method/path match is found.
        foreach ($this->routes as $route) {
            // Route::matches() returns named path parameters or null when it does not match.
            $params = $route->matches($request->method, $request->uri);
            // A non-null value means this route owns the request.
            if ($params !== null) {
                // Return both the route and its parameters to Application::run().
                return [
                    'route'  => $route,
                    'params' => $params,
                ];
            }
        }

        // If no route matches, raise a 404 that Application::run() converts into an HTML response.
        $message = 'No route matched ' . $request->method->value . ' ' . $request->uri;
        throw new RuntimeException($message, 404);
    }
}
