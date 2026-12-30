<?php

declare(strict_types=1);

// Parte di tools/generate-tl.php: Lettura dello schema TL (TL_telegram_v*.tl).

/**
 * @return array{constructors: array<int, array>, methods: array<int, array>}
 */
function parseSchema(string $path): array
{
    $constructors = [];
    $methods = [];
    $inFunctions = false;

    foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim(preg_replace('#//.*$#', '', $line));
        if (str_starts_with($line, '---')) {
            $inFunctions = $line === '---functions---';
            continue;
        }

        $entry = parseDeclaration($line);
        if ($entry === null) {
            continue;
        }
        if ($inFunctions) {
            $methods[] = $entry;
        } else {
            $constructors[] = $entry;
        }
    }

    return ['constructors' => $constructors, 'methods' => $methods];
}

/**
 * Una riga "nome#id param:tipo ... = Risultato;" dello schema.
 *
 * @return array{tl: string, id: string, params: array<int, array>, result: string, generic: bool}|null null se la riga non è una dichiarazione
 */
function parseDeclaration(string $line): ?array
{
    if (!preg_match('/^([\w.]+)#([0-9a-f]+)\s*(.*?)\s*=\s*([\w.<>!%]+);$/', $line, $m)) {
        return null;
    }

    [, $name, $id, $paramString, $result] = $m;
    [$params, $generic] = parseParams($paramString);

    return ['tl' => $name, 'id' => $id, 'params' => $params, 'result' => ltrim($result, '%'), 'generic' => $generic];
}

/**
 * @return array{0: array<int, array{name: string, type: string, optional: bool}>, 1: bool} parametri e se la dichiarazione è generica
 */
function parseParams(string $paramString): array
{
    $params = [];
    $generic = false;
    foreach (preg_split('/\s+/', $paramString, -1, PREG_SPLIT_NO_EMPTY) as $token) {
        if ($token[0] === '{') {
            $generic = true;
            continue;
        }
        $param = parseParam($token);
        if ($param !== null) {
            $params[] = $param;
        }
    }

    return [$params, $generic];
}

/**
 * @return array{name: string, type: string, optional: bool}|null null per i token che non sono parametri e per il campo dei flag
 */
function parseParam(string $token): ?array
{
    if (!str_contains($token, ':')) {
        return null;
    }
    [$name, $type] = explode(':', $token, 2);
    if ($type === '#') {
        return null; // campo dei flag: MadelineProto lo calcola da solo
    }

    $optional = preg_match('/^flags\d*\.(\d+)\?(.+)$/', $type, $fm) === 1;

    return ['name' => $name, 'type' => ltrim($optional ? $fm[2] : $type, '%'), 'optional' => $optional];
}

/**
 * Trova lo schema TL: --schema oppure il TL_telegram_v*.tl più recente di danog/madelineproto.
 *
 * @param array<string, mixed> $opts
 */
function findSchema(array $opts): string
{
    $schemaPath = $opts['schema'] ?? null;
    foreach ([__DIR__ . '/../../vendor/danog/madelineproto/src', __DIR__ . '/../../../../danog/madelineproto/src'] as $dir) {
        $found = $schemaPath === null ? glob($dir . '/TL_telegram_v*.tl') : false;
        if ($found) {
            $schemaPath = end($found);
        }
    }
    if ($schemaPath === null || !is_file($schemaPath)) {
        fail('Schema TL non trovato: passa --schema=/path/TL_telegram_vNNN.tl');
    }

    return $schemaPath;
}
