<?php
declare(strict_types=1);

namespace Core\Http;

use Core\Container\Container;
use ReflectionMethod;
use ReflectionNamedType;

class Dispatcher
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    

    public function dispatch(Route $route, Request $request): Response
    {
        
        $controllerClass  = $route->action[0];
        $controllerMethod = $route->action[1];

        $controller = $this->container->resolve($controllerClass);

        $reflectionMethod = new ReflectionMethod($controller, $controllerMethod);

        $arguments = $this->resolveActionArguments($reflectionMethod, $request);

        $result = $reflectionMethod->invokeArgs($controller, $arguments);

        
        if ($result instanceof Response) {
            return $result;
        }
        return Response::html((string) $result);
    }

    

    private function resolveActionArguments(ReflectionMethod $method, Request $request): array
    {
        $arguments = [];

        foreach ($method->getParameters() as $parameter) {
            $type = $parameter->getType();

            $isClassType =
                $type instanceof ReflectionNamedType
                && !$type->isBuiltin();

            if ($isClassType) {
                $typeName = $type->getName();

                
                
                if ($typeName === Request::class) {
                    $arguments[] = $request;
                } else {
                    $arguments[] = $this->container->resolve($typeName);
                }
                continue;
            }

            
            
            $parameterName  = $parameter->getName();
            $routeValue     = $request->route($parameterName);

            if ($routeValue !== null) {
                $arguments[] = $routeValue;
            } elseif ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
            } else {
                $arguments[] = null;
            }
        }

        return $arguments;
    }
}
