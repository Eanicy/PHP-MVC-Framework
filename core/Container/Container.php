<?php
declare(strict_types=1);

namespace Core\Container;

use Closure;
use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

class Container
{
    // Map of abstract names/interfaces to concrete class names or factory closures.
    private array $bindings;

    // Already-built singleton objects and explicit instances.
    private array $instances;

    public function __construct()
    {
        // Start with no binding rules; Application::registerCoreBindings() fills these.
        $this->bindings  = [];
        // Start with no cached objects; singleton() and instance() add entries here.
        $this->instances = [];
    }

    // Registers a normal binding; resolve() builds a fresh object unless the binding itself caches it.
    public function bind(string $abstract, Closure|string $concrete): void
    {
        // Store the factory or concrete class under the requested abstract key.
        $this->bindings[$abstract] = $concrete;
    }

    // Stores an object that should be returned directly when resolve() asks for this abstract type.
    public function instance(string $abstract, object $instance): void
    {
        // Cache the ready-made object, used for Application, Router, and singleton results.
        $this->instances[$abstract] = $instance;
    }

    // Registers a lazy singleton; the first resolve() builds it, later resolve() calls reuse it.
    public function singleton(string $abstract, Closure|string $concrete): void
    {
        // Wrap the concrete builder so it can cache the object after the first build.
        $factory = function (Container $container) use ($abstract, $concrete) {
            // If the caller supplied a closure, run it with the container.
            if ($concrete instanceof Closure) {
                $object = $concrete($container);
            } else {
                // Otherwise treat the concrete value as a class name and build it through reflection.
                $object = $container->build($concrete);
            }
            // Store the created object so future resolve() calls return the same instance.
            $container->instance($abstract, $object);
            // Return the object to the original resolve() call.
            return $object;
        };

        // Store the singleton factory as the binding for this abstract key.
        $this->bindings[$abstract] = $factory;
    }

    // Finds or creates an object for the requested class/interface; Dispatcher and constructors call this.
    public function resolve(string $abstract): object
    {
        // Return an already-cached singleton or explicit instance if one exists.
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Use a registered binding when the abstract name has one.
        if (isset($this->bindings[$abstract])) {
            $concrete = $this->bindings[$abstract];

            // Factory closures receive the container so they can resolve dependencies.
            if ($concrete instanceof Closure) {
                return $concrete($this);
            }

            // Class-name bindings are built with constructor injection.
            return $this->build($concrete);
        }

        // With no binding, assume the abstract is itself a concrete class name.
        return $this->build($abstract);
    }

    // Builds a class by inspecting its constructor and resolving class-typed parameters.
    public function build(string $class): object
    {
        // Fail clearly if the requested class name cannot be autoloaded.
        if (!class_exists($class)) {
            throw new RuntimeException("Cannot resolve [$class]: class does not exist.");
        }

        // Reflection lets the container inspect constructors without hard-coded factories.
        $reflectionClass = new ReflectionClass($class);

        // Interfaces and abstract classes cannot be instantiated without a binding.
        if (!$reflectionClass->isInstantiable()) {
            throw new RuntimeException("Cannot instantiate [$class].");
        }

        // Look for the constructor so dependencies can be gathered.
        $constructor = $reflectionClass->getConstructor();

        // Classes without constructors can be created immediately.
        if ($constructor === null) {
            return new $class();
        }

        // Collect the constructor arguments in declaration order.
        $arguments = [];
        // Inspect each constructor parameter.
        foreach ($constructor->getParameters() as $parameter) {
            // Read the parameter type, if any.
            $type = $parameter->getType();

            // Only class/interface types can be auto-resolved; scalar values need defaults.
            $isClassType =
                $type instanceof ReflectionNamedType
                && !$type->isBuiltin();

            if ($isClassType) {
                // Recursively resolve the dependency, such as Engine, Connection, or Validator.
                $arguments[] = $this->resolve($type->getName());
                continue;
            }

            // Scalar parameters are allowed when they provide defaults.
            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            // Without a class type or default value, the container cannot know what value to pass.
            $parameterName = $parameter->getName();
            throw new RuntimeException(
                "Cannot resolve parameter \${$parameterName} of [$class]."
            );
        }

        // Instantiate the class with the resolved constructor arguments.
        return $reflectionClass->newInstanceArgs($arguments);
    }
}
