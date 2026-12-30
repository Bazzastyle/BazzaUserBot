<?php

declare(strict_types=1);

// Parte di tools/generate-tl.php: Descrizioni dalla documentazione di MadelineProto (opzionali) e formattazione dei docblock.

function cleanDoc(string $text): string
{
    $text = str_replace(['<br>', '<br/>', '\\_', '*/'], [' ', ' ', '_', '*\\/'], $text);
    $text = preg_replace('#\]\(/API_docs#', '](https://docs.madelineproto.xyz/API_docs', $text);
    $text = preg_replace('#\]\(\.\./#', '](https://docs.madelineproto.xyz/API_docs/', $text);

    return trim(preg_replace('/\s+/', ' ', $text));
}

/**
 * @return array<string, array{desc: string, params: array<string, string>}> chiave: nome TL
 */
function parseDocs(?string $dir, string $kind): array
{
    $out = [];
    if ($dir === null || !is_dir($dir . '/' . $kind)) {
        return $out;
    }

    foreach (glob($dir . '/' . $kind . '/*.md') as $file) {
        $name = basename($file, '.md');
        if ($name !== 'index') {
            $out[$name] = parseDocFile($file);
        }
    }

    return $out;
}

/** @return array{desc: string, params: array<string, string>} */
function parseDocFile(string $file): array
{
    $desc = '';
    $params = [];
    $descLast = false; // true se la colonna "Description" è l'ultima (metodi)
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        if ($desc === '' && preg_match('/^description:\s*"(.*)"\s*$/', $line, $m)) {
            $desc = cleanDoc(stripcslashes($m[1]));
        }
        if (preg_match('/^\|\s*Name\s*\|/', $line)) {
            $descLast = (bool) preg_match('/Description\s*\|\s*Required/', $line);
            continue;
        }
        $row = parseDocRow($line, $descLast);
        if ($row !== null) {
            $params[$row[0]] = $row[1];
        }
    }

    return ['desc' => $desc, 'params' => $params];
}

/** @return array{0: string, 1: string}|null nome del parametro e descrizione, null se la riga non è una riga di tabella dei parametri */
function parseDocRow(string $line, bool $descLast): ?array
{
    if (!str_starts_with($line, '|') || str_starts_with($line, '|--')) {
        return null;
    }
    $cells = explode('|', trim($line, '|'));
    if (count($cells) < 4) {
        return null;
    }

    $rest = array_slice($cells, 2);
    $text = $descLast ? implode('|', array_slice($rest, 0, -1)) : implode('|', array_slice($rest, 1));

    return [str_replace('\\_', '_', trim($cells[0])), cleanDoc($text)];
}

function wrap(string $text, string $prefix, int $width = 100): string
{
    $lines = explode("\n", wordwrap($text, $width - strlen($prefix), "\n", false));

    return implode("\n", array_map(static fn (string $l, int $i): string => ($i === 0 ? '' : ' *     ') . $l, $lines, array_keys($lines)));
}

function docParam(string $type, string $name, string $desc): string
{
    $head = ' * @param ' . $type . ' $' . $name;

    return $desc === '' ? $head : $head . ' ' . wrap($desc, $head . ' ');
}

/** Tipo del docblock (più preciso del tipo PHP). */
function docType(array $r): string
{
    return match ($r['kind']) {
        'obj' => ltrim(str_replace(NS . '\\', '', $r['php']), '\\'),
        'vector' => 'list<' . docType($r['item']) . '>',
        default => $r['php'],
    };
}
