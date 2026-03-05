<?php
require __DIR__ . '/../vendor/autoload.php';
try {
    $g = new \OpenApi\Generator();
    $openapi = $g->generate([__DIR__ . '/test_annot.php'], null, false);
    echo $openapi->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (\Throwable $e) {
    echo 'Err: ' . $e->getMessage() . "\n";
}
