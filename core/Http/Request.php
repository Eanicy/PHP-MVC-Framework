<?php
declare(strict_types=1);

namespace Core\Http;

class Request
{
    
    public HttpMethod $method;

    
    public string $uri;

    
    public array $query;

    
    public array $body;

    
    public array $server;

    

    private array $routeParams;

    public function __construct(
        HttpMethod $method,
        string $uri,
        array $query,
        array $body,
        array $server
    ) {
        $this->method      = $method;
        $this->uri         = $uri;
        $this->query       = $query;
        $this->body        = $body;
        $this->server      = $server;
        $this->routeParams = [];
    }

    

    public static function capture(): self
    {
        $rawUri = $_SERVER['REQUEST_URI'] ?? '/';

        
        $pathOnly = parse_url($rawUri, PHP_URL_PATH);
        if ($pathOnly === false || $pathOnly === null) {
            $pathOnly = '/';
        }

        
        
        $normalisedUri = '/' . trim($pathOnly, '/');

        $rawMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        return new self(
            HttpMethod::fromRequest($rawMethod, $_POST),
            $normalisedUri,
            $_GET,
            $_POST,
            $_SERVER
        );
    }

    

    public function input(string $key, mixed $default = null): mixed
    {
        if (isset($this->body[$key])) {
            return $this->body[$key];
        }
        if (isset($this->query[$key])) {
            return $this->query[$key];
        }
        return $default;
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
        if (isset($this->routeParams[$key])) {
            return $this->routeParams[$key];
        }
        return $default;
    }
}
