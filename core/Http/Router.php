<?php
declare(strict_types=1);

namespace Core\Http;

use RuntimeException;

class Router
{
    
    private array $routes;

    public function __construct()
    {
        $this->routes = [];
    }

    

    public function register(HttpMethod $method, string $uri, array $action): Route
    {
        $route = new Route($method, $uri, $action);
        $this->routes[] = $route;
        return $route;
    }

    public function get(string $uri, array $action): Route
    {
        return $this->register(HttpMethod::GET, $uri, $action);
    }

    public function post(string $uri, array $action): Route
    {
        return $this->register(HttpMethod::POST, $uri, $action);
    }

    public function put(string $uri, array $action): Route
    {
        return $this->register(HttpMethod::PUT, $uri, $action);
    }

    public function delete(string $uri, array $action): Route
    {
        return $this->register(HttpMethod::DELETE, $uri, $action);
    }

    

    public function resolve(Request $request): array
    {
        foreach ($this->routes as $route) {
            $params = $route->matches($request->method, $request->uri);
            if ($params !== null) {
                return [
                    'route'  => $route,
                    'params' => $params,
                ];
            }
        }

        
        $message = 'No route matched ' . $request->method->value . ' ' . $request->uri;
        throw new RuntimeException($message, 404);
    }
}
