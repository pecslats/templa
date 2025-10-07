<?php
include_once __DIR__ . '/TemplateEngine.php';

readonly class MyTemplateEngine extends TemplateEngine
{
    function __construct(
        string $description,
        string $title,
        protected string $css = '',
        protected string $js = '',
        string $baseTemplate = 'base2.php'
    ) {
        parent::__construct($description, $title, $baseTemplate);
    }
}
