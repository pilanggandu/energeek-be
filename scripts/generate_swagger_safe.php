<?php
require __DIR__ . '/../vendor/autoload.php';

$base = realpath(__DIR__ . '/..');
$appDir = $base . '/app';
$outDir = $base . '/storage/api-docs';
if (! is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}

try {
    $g = new \OpenApi\Generator();
    // Disable validation (third argument) to avoid strict validation errors.
    $openapi = $g->generate([$appDir], null, false);

    if (! $openapi) {
        echo "No OpenAPI object generated\n";
        exit(1);
    }

    $json = $openapi->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    file_put_contents($outDir . '/api-docs.json', $json);

    // Create YAML copy
    $data = json_decode($json, true);
    $yaml = Symfony\Component\Yaml\Yaml::dump($data, 20, 2);
    file_put_contents($outDir . '/api-docs.yaml', $yaml);

    echo "Generated docs: $outDir/api-docs.json and api-docs.yaml\n";
    exit(0);
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    exit(1);
}
