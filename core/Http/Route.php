<?php
declare(strict_types=1);

namespace Core\Http;

final class Route
{
    public readonly string $pattern;

    

    public function __construct(
        public readonly HttpMethod $method,
        public readonly string $uri,
        public readonly array $action,
    ) {
        
        $this->pattern = '#^' . preg_replace(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            '(?P<$1>[^/]+)',
            $uri
        ) . '$#';
    }

    public function matches(HttpMethod $method, string $uri): ?array
    {
        if ($method !== $this->method) {
            return null;
        }
        if (!preg_match($this->pattern, $uri, $m)) {
            return null;
        }
        return array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
    }
}
