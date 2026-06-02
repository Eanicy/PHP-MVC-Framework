<?php
declare(strict_types=1);

namespace Core\Http;

class Request
{
    // Normalized HTTP method used by Router::resolve() to match route definitions.
    public HttpMethod $method;

    // Normalized path, such as /contacts/3, without the query string.
    public string $uri;

    // Query string values from $_GET; controllers read these through input().
    public array $query;

    // Form body values from $_POST; controllers read these through input().
    public array $body;

    // Raw server data from $_SERVER kept available for future framework needs.
    public array $server;

    // Parameters extracted from route placeholders, such as ['id' => '3'].
    private array $routeParams;

    public function __construct(
        HttpMethod $method,
        string $uri,
        array $query,
        array $body,
        array $server
    ) {
        // Store the already-normalized request method.
        $this->method      = $method;
        // Store the normalized request path used for route matching.
        $this->uri         = $uri;
        // Store query data so controllers can read filters/search terms.
        $this->query       = $query;
        // Store form data so controllers can read submitted fields.
        $this->body        = $body;
        // Store server data for completeness.
        $this->server      = $server;
        // Route parameters are empty until Application::run() stores router matches here.
        $this->routeParams = [];
    }

    // Called by Application::run() to convert PHP superglobals into a framework Request.
    public static function capture(): self
    {
        // Read the full request URI from the web server, falling back to the home path.
        $rawUri = $_SERVER['REQUEST_URI'] ?? '/';

        // Strip query strings so /contacts?q=a matches the /contacts route.
        $pathOnly = parse_url($rawUri, PHP_URL_PATH);
        // Guard against parse_url() failures by using the home path.
        if ($pathOnly === false || $pathOnly === null) {
            $pathOnly = '/';
        }

        // Normalize leading/trailing slashes so empty paths become / and route matching stays consistent.
        $normalisedUri = '/' . trim($pathOnly, '/');

        // Read the real HTTP method from the server, defaulting to GET.
        $rawMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Build the request object consumed by Router, Dispatcher, and controllers.
        return new self(
            // Convert server method plus hidden _method fields into a supported HttpMethod enum case.
            HttpMethod::fromRequest($rawMethod, $_POST),
            // Store the normalized path for route matching.
            $normalisedUri,
            // Pass query values for search fields and URL parameters.
            $_GET,
            // Pass form body values for create/update/delete requests.
            $_POST,
            // Pass server data for any lower-level request inspection.
            $_SERVER
        );
    }

    // Controllers call this to read form body values first, then query values, then a default.
    public function input(string $key, mixed $default = null): mixed
    {
        // Prefer POST/form data so submitted fields override same-named query parameters.
        if (isset($this->body[$key])) {
            return $this->body[$key];
        }
        // Fall back to query-string data, used by ContactController::index() for search.
        if (isset($this->query[$key])) {
            return $this->query[$key];
        }
        // Return the caller's fallback when the key is not present anywhere.
        return $default;
    }

    // Application::run() calls this after Router::resolve() extracts placeholders from the URI.
    public function setRouteParams(array $params): void
    {
        // Store path variables for Dispatcher::resolveActionArguments().
        $this->routeParams = $params;
    }

    // Dispatcher calls this to pass named route values into scalar controller method parameters.
    public function route(string $key, ?string $default = null): ?string
    {
        // Return the route placeholder value when it was matched.
        if (isset($this->routeParams[$key])) {
            return $this->routeParams[$key];
        }
        // Return the default when the route did not define the requested placeholder.
        return $default;
    }
}
