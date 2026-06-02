<?php
declare(strict_types=1);

namespace Core\Http;

class Route
{
    // HTTP method this route accepts; Router::resolve() compares it to Request::$method.
    public HttpMethod $method;

    // Original URI pattern from routes/web.php, such as /contacts/{id}.
    public string $uri;

    // Controller class and method pair, passed to Dispatcher::dispatch().
    public array $action;

    // Compiled regular expression used to test incoming request paths and capture placeholders.
    public string $pattern;

    public function __construct(HttpMethod $method, string $uri, array $action)
    {
        // Store the method declared by Router::get(), post(), put(), or delete().
        $this->method  = $method;
        // Store the route path as written in routes/web.php.
        $this->uri     = $uri;
        // Store the destination controller method for the dispatcher.
        $this->action  = $action;
        // Convert placeholder syntax into a regex once so matching is quick later.
        $this->pattern = $this->compilePattern($uri);
    }

    // Called by Router::resolve() for each registered route until one matches the current request.
    public function matches(HttpMethod $method, string $uri): ?array
    {
        // Reject immediately when the HTTP method differs.
        if ($method !== $this->method) {
            return null;
        }

        // Run the compiled regex against the request URI.
        $matches = [];
        // A non-match means this route is not responsible for the request.
        if (!preg_match($this->pattern, $uri, $matches)) {
            return null;
        }

        // Keep only named captures, because numeric regex captures are not useful to controllers.
        $parameters = [];
        // Convert regex matches like ['id' => '3'] into route parameters.
        foreach ($matches as $key => $value) {
            // Named captures have string keys; numeric captures are skipped.
            if (is_string($key)) {
                $parameters[$key] = $value;
            }
        }
        // Return path variables so Application::run() can store them on the Request.
        return $parameters;
    }

    // Converts /contacts/{id} into a regex that captures id for controller method arguments.
    private function compilePattern(string $uri): string
    {
        // Match placeholders that start with a letter/underscore and continue with letters, digits, or underscores.
        $placeholderRegex     = '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/';
        // Replace each placeholder with a named capture that stops before the next slash.
        $namedCaptureTemplate = '(?P<$1>[^/]+)';

        // Build the path regex while preserving normal path text.
        $pathRegex = preg_replace($placeholderRegex, $namedCaptureTemplate, $uri);

        // Anchor the regex so partial matches do not accidentally route the wrong URL.
        return '#^' . $pathRegex . '$#';
    }
}
