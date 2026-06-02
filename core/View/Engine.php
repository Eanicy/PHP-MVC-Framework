<?php
declare(strict_types=1);

namespace Core\View;

use RuntimeException;

class Engine
{
    // Root directory for templates; Application binds this to app/Views.
    private string $viewPath;

    // Variables available in every template, such as $app from config/app.php.
    private array $globals;

    // Layout template selected by $view->extend() inside a view.
    private ?string $layout;

    // Named output sections captured by start()/end(), especially the content section.
    private array $sections;

    // Name of the section currently being buffered, or null when no section is open.
    private ?string $currentSection;

    public function __construct(string $viewPath, array $globals = [])
    {
        // Store where renderTemplate() should look for PHP template files.
        $this->viewPath        = $viewPath;
        // Store global variables shared by layout and page templates.
        $this->globals         = $globals;
        // No layout is selected until a template calls extend().
        $this->layout          = null;
        // Sections reset before each top-level render.
        $this->sections        = [];
        // No section buffer is open at construction time.
        $this->currentSection  = null;
    }

    // Controllers call this to turn a template name and data array into HTML.
    public function render(string $template, array $data = []): string
    {
        // Clear any layout choice left from a previous render on the same Engine instance.
        $this->layout   = null;
        // Clear captured sections so pages do not leak content into each other.
        $this->sections = [];

        // Render the requested page template first; it may call extend() and define sections.
        $renderedContent = $this->renderTemplate($template, $data);

        // If the page did not select a layout, return its raw rendered output.
        if ($this->layout === null) {
            return $renderedContent;
        }

        // If the page did not explicitly capture a content section, use the whole page output as content.
        if (!isset($this->sections['content'])) {
            $this->sections['content'] = $renderedContent;
        }

        // Render the chosen layout; it can call section('content') to place the page body.
        return $this->renderTemplate($this->layout, $data);
    }

    // Templates call this to choose a layout, usually layouts.app.
    public function extend(string $layout): void
    {
        // Store the layout name for render() to process after the page template finishes.
        $this->layout = $layout;
    }

    // Templates call this before outputting a named section.
    public function start(string $name): void
    {
        // Remember which section is being captured.
        $this->currentSection = $name;
        // Start buffering so template output can be saved instead of immediately returned.
        ob_start();
    }

    // Templates call this after a section to store the captured HTML.
    public function end(): void
    {
        // Ending without a matching start() is a template error.
        if ($this->currentSection === null) {
            throw new RuntimeException('No section started.');
        }

        // Stop buffering and capture the section's generated HTML.
        $captured = ob_get_clean();
        // Save the captured output under its section name.
        $this->sections[$this->currentSection] = (string) $captured;
        // Mark that no section is currently open.
        $this->currentSection = null;
    }

    // Layouts call this to insert a captured section, commonly the page content.
    public function section(string $name, string $default = ''): string
    {
        // Return the captured section when it exists.
        if (isset($this->sections[$name])) {
            return $this->sections[$name];
        }
        // Return the fallback when a section was not provided by the page.
        return $default;
    }

    // Templates call this before echoing dynamic data into HTML.
    public function escape(mixed $value): string
    {
        // Convert values to strings and HTML-escape quotes/special characters for safety.
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    // Low-level renderer used by render() for both page templates and layouts.
    private function renderTemplate(string $template, array $data): string
    {
        // Convert dot notation like contacts.index into contacts/index.php.
        $fileRelative = str_replace('.', '/', $template) . '.php';
        // Build the absolute template path under app/Views.
        $file = $this->viewPath . '/' . $fileRelative;

        // Fail clearly if the controller asks for a missing template.
        if (!is_file($file)) {
            throw new RuntimeException("View not found: $template ($file)");
        }

        // Copy globals to a local variable so extract() can expose them to the template.
        $globalVars = $this->globals;

        // Expose controller data as local template variables, without overwriting existing locals.
        extract($data, EXTR_SKIP);
        // Expose global app data as local template variables, such as $app.
        extract($globalVars, EXTR_SKIP);

        // Give templates a $view helper for extend(), start(), section(), and escape().
        $view = $this;

        // Buffer template output so renderTemplate() returns a string instead of echoing immediately.
        ob_start();
        // Execute the PHP template in the local variable scope prepared above.
        require $file;
        // Capture the template output and close the buffer.
        $output = ob_get_clean();

        // Return a string even if buffering produced false for an unexpected reason.
        return (string) $output;
    }
}
