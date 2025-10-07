<?php
include_once dirname(__DIR__) . '/lib/TemplateEngine.php';

$templateEngine = new TemplateEngine(
    $description = 'the content of meta description',
    $title = 'Home'
);

// include_once dirname(__DIR__) . '/lib/MyTemplateEngine.php';

// $templateEngine = new MyTemplateEngine(
//     $description = 'the content of meta description',
//     $title = 'Home',
//     $css = 'home.css',
//     $js = 'home.js',
//     $baseTemplate = 'base2.php'
// );
