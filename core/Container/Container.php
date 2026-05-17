<?php
declare(strict_types=1);

namespace Core\Container;

use Closure;
use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

class Container
{
    

    private array $bindings;

    

    private array $instances;

    public function __construct()
    {
        $this->bindings  = [];
        $this->instances = [];
    }

    

    public function bind(string $abstract, Closure|string $concrete): void
    {
        $this->bindings[$abstract] = $concrete;
    }

    

    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    

    public function singleton(string $abstract, Closure|string $concrete): void
    {
        
        $factory = function (Container $container) use ($abstract, $concrete) {
            if ($concrete instanceof Closure) {
                $object = $concrete($container);
            } else {
                $object = $container->build($concrete);
            }
            
            $container->instance($abstract, $object);
            return $object;
        };

        $this->bindings[$abstract] = $factory;
    }

    

    public function resolve(string $abstract): object
    {
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        if (isset($this->bindings[$abstract])) {
            $concrete = $this->bindings[$abstract];

            if ($concrete instanceof Closure) {
                return $concrete($this);
            }

            
            return $this->build($concrete);
        }

        
        return $this->build($abstract);
    }

    

    public function build(string $class): object
    {
        if (!class_exists($class)) {
            throw new RuntimeException("Cannot resolve [$class]: class does not exist.");
        }

        $reflectionClass = new ReflectionClass($class);

        if (!$reflectionClass->isInstantiable()) {
            throw new RuntimeException("Cannot instantiate [$class].");
        }

        $constructor = $reflectionClass->getConstructor();

        
        if ($constructor === null) {
            return new $class();
        }

        
        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            $isClassType =
                $type instanceof ReflectionNamedType
                && !$type->isBuiltin();

            if ($isClassType) {
                
                $arguments[] = $this->resolve($type->getName());
                continue;
            }

            
            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            $parameterName = $parameter->getName();
            throw new RuntimeException(
                "Cannot resolve parameter \${$parameterName} of [$class]."
            );
        }

        return $reflectionClass->newInstanceArgs($arguments);
    }
}
