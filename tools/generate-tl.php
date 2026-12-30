#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Rigenera src/Tl/{Type,Constructor,Api}/ e src/Tl/{Registry,Api}.php dallo schema TL di MadelineProto:
 *
 *   - un'interfaccia per ogni tipo TL            (Tl\Type\InputPeer)
 *   - una classe readonly per ogni costruttore   (Tl\Constructor\InputPeerUser)
 *   - una classe per ogni namespace di metodi    (Tl\Api\Messages::sendMessage(...))
 *
 * Lo schema (struttura, tipi, flag) viene da TL_telegram_v*.tl dentro danog/madelineproto. Le descrizioni
 * (opzionali) vengono dalla documentazione https://docs.madelineproto.xyz/API_docs/ , il cui sorgente è
 * https://github.com/danog/MadelineProtoDocs (cartella docs/API_docs).
 *
 *   php tools/generate-tl.php [--schema=/path/TL_telegram_v234.tl] [--docs=/path/MadelineProtoDocs/docs/API_docs] [--out=/dir]
 *
 * --out cambia la cartella di destinazione (default src/Tl): lo usa tools/check-tl.php per confrontare senza toccare
 * i file del repository.
 *
 * Sovrascrive per intero i file generati: controlla il diff ed esegui i test prima di committare.
 */

foreach (['names', 'schema', 'docs', 'constructors', 'methods'] as $part) {
    require_once __DIR__ . "/tl/{$part}.php";
}

function fail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

/**
 * @param array<int, array> $constructors
 * @return array<string, true> nomi dei tipi TL, senza i builtin Bool e Null
 */
function collectTypes(array $constructors): array
{
    $types = [];
    foreach ($constructors as $c) {
        $types[$c['result']] = true;
    }
    unset($types['Bool'], $types['Null']);

    return $types;
}

/** Pulizia: si rigenera tutto. */
function cleanOutput(): void
{
    foreach (['Type', 'Constructor', 'Api'] as $dir) {
        if (!is_dir(OUT . '/' . $dir)) {
            continue;
        }
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(OUT . '/' . $dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $f) {
            $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
    }
}

/**
 * Segna un nome come usato; due nomi uguali a meno delle maiuscole finirebbero nello stesso file su filesystem case-insensitive.
 *
 * @param array<string, true> $seen
 */
function claim(array &$seen, string $prefix, string $what, string $name): void
{
    $key = strtolower($prefix . $name);
    if (isset($seen[$key])) {
        fail("Collisione di nomi (case-insensitive) tra {$what}: {$name}");
    }
    $seen[$key] = true;
}

function main(): void
{
    $opts = getopt('', ['schema::', 'docs::', 'out::']);
    define('OUT', rtrim((string) ($opts['out'] ?? __DIR__ . '/../src/Tl'), '/'));
    $schemaPath = findSchema($opts);
    $docsDir = $opts['docs'] ?? null;
    $layer = preg_match('/_v(\d+)\.tl$/', $schemaPath, $m) ? $m[1] : '?';

    $schema = parseSchema($schemaPath);
    $ctorDocs = parseDocs($docsDir, 'constructors');
    $methodDocs = parseDocs($docsDir, 'methods');

    $constructors = array_values(array_filter($schema['constructors'], static fn (array $c): bool => !in_array($c['tl'], BUILTIN_CONSTRUCTORS, true)));
    $types = collectTypes($constructors);

    cleanOutput();
    $seen = [];
    writeTypes($types, $seen);
    $registry = writeConstructors($constructors, $types, $ctorDocs, $seen);
    writeRegistry($registry, $layer);

    $byNamespace = groupMethods($schema);
    $totalMethods = 0;
    foreach ($byNamespace as $namespace => $methods) {
        $totalMethods += count($methods);
        writeApiClass($namespace, $methods, $types, $methodDocs, $layer);
    }
    writeFacade(array_keys($byNamespace));

    printf("Layer %s: %d tipi, %d costruttori, %d metodi in %d namespace.\n", $layer, count($types), count($registry), $totalMethods, count($byNamespace));
    if ($docsDir === null) {
        echo "(nessuna documentazione: passa --docs=.../docs/API_docs per le descrizioni)\n";
    }
}

main();
