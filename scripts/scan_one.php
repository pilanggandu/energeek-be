<?php
require __DIR__ . '/../vendor/autoload.php';
$path = __DIR__ . '/../app/Http/Controllers/Api/ProjectController.php';
$dir = __DIR__ . '/../app';
$g = new \OpenApi\Generator();
try {
    $openapi = $g->generate([$dir], null, true);
    if ($openapi) {
        echo $openapi->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } else {
        echo "No OpenAPI object generated.\n";
    }
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
