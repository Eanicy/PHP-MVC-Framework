<?php
declare(strict_types=1);

namespace Core\View;

use RuntimeException;

class Engine
{
    
    private string $viewPath;

    

    private array $globals;

    
    private ?string $layout;

    

    private array $sections;

    
    private ?string $currentSection;

    public function __construct(string $viewPath, array $globals = [])
    {
        $this->viewPath        = $viewPath;
        $this->globals         = $globals;
        $this->layout          = null;
        $this->sections        = [];
        $this->currentSection  = null;
    }

    

    public function render(string $template, array $data = []): string
    {
        
        $this->layout   = null;
        $this->sections = [];

        $renderedContent = $this->renderTemplate($template, $data);

        if ($this->layout === null) {
            
            return $renderedContent;
        }

        
        
        if (!isset($this->sections['content'])) {
            $this->sections['content'] = $renderedContent;
        }

        return $this->renderTemplate($this->layout, $data);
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

        $captured = ob_get_clean();
        $this->sections[$this->currentSection] = (string) $captured;
        $this->currentSection = null;
    }

    

    public function section(string $name, string $default = ''): string
    {
        if (isset($this->sections[$name])) {
            return $this->sections[$name];
        }
        return $default;
    }

    

    public function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    

    

    private function renderTemplate(string $template, array $data): string
    {
        $fileRelative = str_replace('.', '/', $template) . '.php';
        $file = $this->viewPath . '/' . $fileRelative;

        if (!is_file($file)) {
            throw new RuntimeException("View not found: $template ($file)");
        }

        
        
        
        $globalVars = $this->globals;

        
        extract($data, EXTR_SKIP);
        extract($globalVars, EXTR_SKIP);

        
        $view = $this;

        
        ob_start();
        require $file;
        $output = ob_get_clean();

        return (string) $output;
    }
}
