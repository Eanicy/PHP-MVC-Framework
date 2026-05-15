<?php
declare(strict_types=1);

namespace Core\Http;

final class Request
{
    
    private array $routeParams = [];

    public function __construct(
        public readonly HttpMethod $method,
        public readonly string $uri,
        public readonly array $query,
        public readonly array $body,
        public readonly array $server,
    ) {}

    public static function capture(): self
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return new self(
            method: HttpMethod::fromRequest($_SERVER['REQUEST_METHOD'] ?? 'GET', $_POST),
            uri:    '/' . trim($uri, '/'),
            query:  $_GET,
            body:   $_POST,
            server: $_SERVER,
        );
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    public function route(string $key, ?string $default = null): ?string
    {
        return $this->routeParams[$key] ?? $default;
    }
}
