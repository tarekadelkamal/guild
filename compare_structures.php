<?php

$source = 'C:/work/te/laraShefae';
$target = 'C:/work/te/guild';

$ignore = ['.git', 'node_modules', 'vendor', 'storage', '.idea', '.vscode'];

function scan($dir, $prefix = '') {
    global $ignore;
    $results = [];
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        if (in_array($item, $ignore)) continue;

        $path = $dir . '/' . $item;
        $relativePath = $prefix . $item;

        if (is_dir($path)) {
            $results[$relativePath] = 'dir';
            $results = array_merge($results, scan($path, $relativePath . '/'));
        } else {
            $results[$relativePath] = 'file';
        }
    }
    return $results;
}

echo "Scanning Source: $source\n";
$sourceItems = scan($source);
echo "Scanning Target: $target\n";
$targetItems = scan($target);

$missing = [];
$typeMismatch = [];

foreach ($sourceItems as $path => $type) {
    if (!isset($targetItems[$path])) {
        $missing[] = $path;
    } elseif ($targetItems[$path] !== $type) {
        $typeMismatch[] = $path;
    }
}

echo "\n--- Missing Items in Target (" . count($missing) . ") ---\n";
// Group by top-level directory for readability
$groupedMissing = [];
foreach ($missing as $path) {
    $parts = explode('/', $path);
    $root = $parts[0];
    $groupedMissing[$root][] = $path;
}

foreach ($groupedMissing as $root => $paths) {
    if (count($paths) > 10) {
        echo "$root/ (" . count($paths) . " items missing)\n";
    } else {
        foreach ($paths as $path) {
            echo "$path\n";
        }
    }
}

echo "\n--- Composer Dependency Check ---\n";
$sourceComposer = json_decode(file_get_contents($source . '/composer.json'), true);
$targetComposer = json_decode(file_get_contents($target . '/composer.json'), true);

$sourceRequire = $sourceComposer['require'] ?? [];
$targetRequire = $targetComposer['require'] ?? [];
$sourceDev = $sourceComposer['require-dev'] ?? [];
$targetDev = $targetComposer['require-dev'] ?? [];

$missingRequire = array_diff_key($sourceRequire, $targetRequire);
$missingDev = array_diff_key($sourceDev, $targetDev);

echo "\nMissing require dependencies:\n";
foreach ($missingRequire as $pkg => $ver) {
    echo " - $pkg ($ver)\n";
}

echo "\nMissing require-dev dependencies:\n";
foreach ($missingDev as $pkg => $ver) {
    echo " - $pkg ($ver)\n";
}
