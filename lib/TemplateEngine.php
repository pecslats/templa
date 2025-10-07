<?php
define('TEMPLATES', dirname(__DIR__) . '/templates');

readonly class TemplateEngine
{
    private string $contents;

    function __construct(
        private string $description,
        private string $title,
        string $baseTemplate = 'base.php'
    ) {
        ob_start();
        include_once TEMPLATES . "{$_SERVER['REQUEST_URI']}index.php";
        $this->contents = ob_get_clean();

        include_once TEMPLATES . "/base/{$baseTemplate}";
    }
}
