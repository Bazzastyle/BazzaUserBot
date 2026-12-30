#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Updates the layer and the counts quoted in README.md and README.en.md after tools/generate-tl.php, reading them
 * from the line the generator prints ("Layer 239: 709 tipi, 1827 costruttori, 915 metodi in 29 namespace.").
 *
 *   php tools/update-tl-readme.php /path/to/generator-output.log
 *
 * Used by the "Regenerate TL" workflow so that the READMEs never lag behind src/Tl.
 */

$log = (string) @file_get_contents($argv[1] ?? '');
if (preg_match('/^Layer (\d+): (\d+) tipi, (\d+) costruttori, (\d+) metodi/m', $log, $m) !== 1) {
    fwrite(STDERR, "Generator output not found: pass the log of tools/generate-tl.php\n");
    exit(1);
}
[, $layer, $types, $constructors, $methods] = $m;

$replacements = [
    '/\(layer \d+\)/' => "(layer {$layer})",
    '/(Tl\\\\Type\\\\\*`: [^(\n]*\()\d+(\))/' => "\${1}{$types}\${2}",
    '/(Tl\\\\Constructor\\\\\*`: [^(\n]*\()\d+(\))/' => "\${1}{$constructors}\${2}",
    '/(Tl\\\\Api\\\\\*`: [^(\n]*\()\d+( (?:metodi|methods)\))/' => "\${1}{$methods}\${2}",
];

foreach (['README.md', 'README.en.md'] as $name) {
    $path = dirname(__DIR__) . '/' . $name;
    $text = (string) file_get_contents($path);
    foreach ($replacements as $pattern => $replacement) {
        $text = (string) preg_replace($pattern, $replacement, $text);
    }
    file_put_contents($path, $text);
}

printf("READMEs updated: layer %s, %d types, %d constructors, %d methods.\n", $layer, $types, $constructors, $methods);
