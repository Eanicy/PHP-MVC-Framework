<?php
declare(strict_types=1);

namespace Core\Http;

use Core\Container\Container;
use ReflectionMethod;
use ReflectionNamedType;

final class Dispatcher
{
    public function __construct(private readonly Container $container) {}

    public function dispatch(Route $route, Request $request): Response
    {
        [$class, $method] = $route->action;
        $controller = $this->container->make($class);

        $ref = new ReflectionMethod($controller, $method);
        $args = [];
        foreach ($ref->getParameters() as $p) {
            $type = $p->getType();
            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $args[] = $type->getName() === Request::class
                    ? $request
                    : $this->container->make($type->getName());
                continue;
            }
            $name = $p->getName();
            $args[] = $request->route($name) ?? ($p->isDefaultValueAvailable() ? $p->getDefaultValue() : null);
        }

        $result = $ref->invokeArgs($controller, $args);

        return $result instanceof Response ? $result : Response::html((string) $result);
    }
}
