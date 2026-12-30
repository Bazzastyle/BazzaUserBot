#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Checks that the typed TL classes in src/Tl are in step with the MadelineProto that is installed.
 *
 *   php tools/check-tl.php
 *
 * Runs tools/generate-tl.php into a temporary folder (no network, no descriptions) and compares it with the
 * committed files, ignoring doc comments: the descriptions come from MadelineProto's documentation and cannot be
 * rebuilt offline, the code can. Exits with status 1 when a Telegram layer change added, removed or changed
 * something, and says what, so the fix is "regenerate" (see the README) and not a guess.
 */

$root = dirname(__DIR__);
$tmp = sys_get_temp_dir() . '/bzu_tlcheck_' . bin2hex(random_bytes(4));
mkdir($tmp, 0775, true);

register_shutdown_function(static function () use ($tmp): void {
    removeTree($tmp);
});

$command = sprintf('%s %s --out=%s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($root . '/tools/generate-tl.php'), escapeshellarg($tmp));
exec($command, $output, $status);
if ($status !== 0) {
    fwrite(STDERR, implode("\n", $output) . "\n");
    exit(2);
}

$committed = collect($root . '/src/Tl');
$generated = collect($tmp);

$added = array_values(array_diff(array_keys($generated), array_keys($committed)));
$removed = array_values(array_diff(array_keys($committed), array_keys($generated)));
$changed = array_values(array_filter(
    array_intersect(array_keys($generated), array_keys($committed)),
    static fn (string $file): bool => $generated[$file] !== $committed[$file],
));
sort($added);
sort($removed);
sort($changed);

$layerOf = static function (string $dir): string {
    foreach (glob($dir . '/Api/*.php') ?: [] as $file) {
        if (preg_match('/\(layer (\d+)\)/', (string) file_get_contents($file), $m) === 1) {
            return $m[1];
        }
    }

    return '?';
};
$committedLayer = $layerOf($root . '/src/Tl');
$installedLayer = $layerOf($tmp);

if ($added === [] && $removed === [] && $changed === []) {
    printf("src/Tl is in step with the installed MadelineProto (layer %s, %d generated files).\n", $installedLayer, count($generated));
    exit(0);
}

printf("src/Tl is NOT in step with the installed MadelineProto: committed layer %s, installed layer %s.\n", $committedLayer, $installedLayer);
foreach (['new in the schema' => $added, 'gone from the schema' => $removed, 'changed' => $changed] as $label => $files) {
    if ($files === []) {
        continue;
    }
    printf("  %d %s:\n", count($files), $label);
    foreach (array_slice($files, 0, 12) as $file) {
        echo "    {$file}\n";
    }
    if (count($files) > 12) {
        printf("    ... and %d more\n", count($files) - 12);
    }
}
echo "Regenerate with: php tools/generate-tl.php --docs=<MadelineProtoDocs>/docs/API_docs (see the README), then run the tests.\n";
exit(1);

/**
 * Reads the generated files of a src/Tl folder (Type, Constructor, Api, Registry.php, Api.php) as normalised code.
 *
 * @return array<string, string> path relative to the folder => code without doc comments and extra whitespace
 */
function collect(string $dir): array
{
    $files = [];
    foreach (['Type', 'Constructor', 'Api'] as $sub) {
        if (!is_dir($dir . '/' . $sub)) {
            continue;
        }
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/' . $sub, FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->isFile()) {
                $files[substr($file->getPathname(), strlen($dir) + 1)] = normalise((string) file_get_contents($file->getPathname()));
            }
        }
    }
    foreach (['Registry.php', 'Api.php'] as $name) {
        if (is_file($dir . '/' . $name)) {
            $files[$name] = normalise((string) file_get_contents($dir . '/' . $name));
        }
    }

    return $files;
}

function normalise(string $code): string
{
    $code = (string) preg_replace('#/\*\*.*?\*/#s', '', $code);

    return trim((string) preg_replace('/\s+/', ' ', $code));
}

function removeTree(string $path): void
{
    if (!is_dir($path)) {
        return;
    }
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
        $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
    }
    rmdir($path);
}
