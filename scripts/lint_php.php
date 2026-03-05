<?php
$dir = __DIR__ . '/../app';
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$errors = [];
foreach ($it as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $path = $file->getPathname();
        $output = null;
        $return = null;
        exec('php -l ' . escapeshellarg($path) . ' 2>&1', $output, $return);
        $out = implode("\n", $output);
        if ($return !== 0) {
            echo "ERROR: $path\n$out\n\n";
            $errors[] = $path;
        }
    }
}
if (empty($errors)) {
    echo "No syntax errors found.\n";
}
