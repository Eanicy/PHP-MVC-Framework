<?php
declare(strict_types=1);

namespace Core\Http;

use Core\Container\Container;
use ReflectionMethod;
use ReflectionNamedType;

class Dispatcher
{
    public function __construct(
        // Container used to build controllers and action dependencies.
        private Container $container
    ) {}

    // Called by Application::run() after routing; it invokes the matched controller action.
    public function dispatch(Route $route, Request $request): Response
    {
        // The route action is [ControllerClass::class, 'method'] as defined in routes/web.php.
        $controllerClass  = $route->action[0];
        // Store the method name separately for reflection and invocation.
        $controllerMethod = $route->action[1];

        // Resolve the controller through the container so constructor dependencies are injected.
        $controller = $this->container->resolve($controllerClass);

        // Reflection exposes action parameters so the dispatcher can pass Request, services, or route values.
        $reflectionMethod = new ReflectionMethod($controller, $controllerMethod);

        // Build the ordered argument list expected by the controller method.
        $arguments = $this->resolveActionArguments($reflectionMethod, $request);

        // Call the controller method and capture its return value.
        $result = $reflectionMethod->invokeArgs($controller, $arguments);

        // Controllers normally return Response objects directly.
        if ($result instanceof Response) {
            return $result;
        }
        // String-like controller results are wrapped as HTML responses for convenience.
        return Response::html((string) $result);
    }

    // Resolves controller action parameters; called only from dispatch().
    private function resolveActionArguments(ReflectionMethod $method, Request $request): array
    {
        // Arguments are collected in the same order the controller method declares them.
        $arguments = [];

        // Inspect each action parameter.
        foreach ($method->getParameters() as $parameter) {
            // Read the declared type so class dependencies can be recognized.
            $type = $parameter->getType();

            // Class/interface types come from the request object or the container.
            $isClassType =
                $type instanceof ReflectionNamedType
                && !$type->isBuiltin();

            if ($isClassType) {
                // Store the fully qualified class/interface name.
                $typeName = $type->getName();

                // Pass the current Request directly instead of building a new one.
                if ($typeName === Request::class) {
                    $arguments[] = $request;
                } else {
                    // Resolve other class-typed parameters from the container.
                    $arguments[] = $this->container->resolve($typeName);
                }
                continue;
            }

            // Scalar parameters are matched by name against route placeholders, such as string $id.
            $parameterName  = $parameter->getName();
            // Pull a value like /contacts/{id} from Request::$routeParams.
            $routeValue     = $request->route($parameterName);

            // Use the route value when available.
            if ($routeValue !== null) {
                $arguments[] = $routeValue;
            // Otherwise use the method's default value if it has one.
            } elseif ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
            } else {
                // Last resort keeps invocation possible, though required scalars should usually be route params.
                $arguments[] = null;
            }
        }

        // Return the ready argument list to dispatch().
        return $arguments;
    }
}
