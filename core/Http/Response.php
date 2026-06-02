<?php
declare(strict_types=1);

namespace Core\Http;

class Response
{
    // HTML/text body that send() echoes to the browser.
    private string $body;

    // HTTP status code set before output, such as 200, 302, 404, or 422.
    private int $status;

    // Response headers set by factory helpers or controller code.
    private array $headers;

    public function __construct(string $body = '', int $status = 200)
    {
        // Store the response content.
        $this->body    = $body;
        // Store the HTTP status code.
        $this->status  = $status;
        // Start with no headers; helpers add Content-Type or Location.
        $this->headers = [];
    }

    // Factory used by controllers and Application error handling to return HTML.
    public static function html(string $html, int $status = 200): self
    {
        // Create the response with the provided HTML body and status.
        $response = new self($html, $status);
        // Tell the browser the body is UTF-8 HTML.
        $response->withHeader('Content-Type', 'text/html; charset=utf-8');
        // Return the configured response to the controller/dispatcher.
        return $response;
    }

    // Factory used after successful create/update/delete actions to navigate the browser elsewhere.
    public static function redirect(string $to, int $status = 302): self
    {
        // Redirect responses do not need a body.
        $response = new self('', $status);
        // Location tells the browser which URL to request next.
        $response->withHeader('Location', $to);
        // Return the configured redirect response.
        return $response;
    }

    // Adds or replaces a header; helpers and future controller code call this before send().
    public function withHeader(string $name, string $value): self
    {
        // Store by header name so later calls can override earlier values.
        $this->headers[$name] = $value;
        // Return $this to allow fluent setup.
        return $this;
    }

    // Called by Application::run() after dispatching to emit the final HTTP response.
    public function send(): void
    {
        // Set the status code before headers/body are sent.
        http_response_code($this->status);

        // Send each collected header to PHP's response layer.
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        // Output the body last so the browser receives the rendered page.
        echo $this->body;
    }
}
