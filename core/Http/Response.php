<?php
declare(strict_types=1);

namespace Core\Http;

class Response
{
    
    private string $body;

    
    private int $status;

    

    private array $headers;

    public function __construct(string $body = '', int $status = 200)
    {
        $this->body    = $body;
        $this->status  = $status;
        $this->headers = [];
    }

    

    public static function html(string $html, int $status = 200): self
    {
        $response = new self($html, $status);
        $response->withHeader('Content-Type', 'text/html; charset=utf-8');
        return $response;
    }

    

    public static function redirect(string $to, int $status = 302): self
    {
        $response = new self('', $status);
        $response->withHeader('Location', $to);
        return $response;
    }

    

    public function withHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    

    public function send(): void
    {
        http_response_code($this->status);

        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        echo $this->body;
    }
}
