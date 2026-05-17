<?php
declare(strict_types=1);

namespace Core\Http;

class Route
{
    
    public HttpMethod $method;

    
    public string $uri;

    

    public array $action;

    
    public string $pattern;

    public function __construct(HttpMethod $method, string $uri, array $action)
    {
        $this->method  = $method;
        $this->uri     = $uri;
        $this->action  = $action;
        $this->pattern = $this->compilePattern($uri);
    }

    

    public function matches(HttpMethod $method, string $uri): ?array
    {
        if ($method !== $this->method) {
            return null;
        }

        $matches = [];
        if (!preg_match($this->pattern, $uri, $matches)) {
            return null;
        }

        
        
        $parameters = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $parameters[$key] = $value;
            }
        }
        return $parameters;
    }

    

    private function compilePattern(string $uri): string
    {
        $placeholderRegex     = '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/';
        $namedCaptureTemplate = '(?P<$1>[^/]+)';

        $pathRegex = preg_replace($placeholderRegex, $namedCaptureTemplate, $uri);

        return '#^' . $pathRegex . '$#';
    }
}
