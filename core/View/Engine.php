<?php
declare(strict_types=1);

namespace Core\View;

use RuntimeException;

final class Engine
{
    private ?string $layout = null;
    private array $sections = [];
    private ?string $currentSection = null;

    public function __construct(
        private readonly string $viewPath,
        private readonly array $globals = [],
    ) {}

    public function render(string $template, array $data = []): string
    {
        $this->layout = null;
        $this->sections = [];
        $content = $this->capture($template, $data);
        if ($this->layout === null) {
            return $content;
        }
        $this->sections['content'] ??= $content;
        return $this->capture($this->layout, $data);
    }

    private function capture(string $template, array $data): string
    {
        $file = $this->viewPath . '/' . str_replace('.', '/', $template) . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("View not found: $template ($file)");
        }
        $globals = $this->globals;
        extract($data, EXTR_SKIP);
        extract($globals, EXTR_SKIP);
        $view = $this;
        ob_start();
        require $file; 
        return (string) ob_get_clean();
    }

    public function extend(string $layout): void
    {
        $this->layout = $layout;
    }

    public function start(string $name): void
    {
        $this->currentSection = $name;
        ob_start();
    }

    public function end(): void
    {
        if ($this->currentSection === null) {
            throw new RuntimeException('No section started.');
        }
        $this->sections[$this->currentSection] = (string) ob_get_clean();
        $this->currentSection = null;
    }

    public function section(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }

    public function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
