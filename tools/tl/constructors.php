<?php

declare(strict_types=1);

// Parte di tools/generate-tl.php: Generazione di interfacce dei tipi, classi dei costruttori e Registry.

// 4a. Interfacce dei tipi
/**
 * @param array<string, true> $types
 * @param array<string, true> $seen
 */
function writeTypes(array $types, array &$seen): void
{
    foreach (array_keys($types) as $type) {
        claim($seen, 'T:', 'tipi', $type);

        [, $class] = splitName($type);
        $doc = "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
            . " * Tipo TL \"{$type}\": implementato dai costruttori in Tl\\Constructor.\n *\n"
            . " * @see https://docs.madelineproto.xyz/API_docs/types/{$type}.html\n */\n";
        write(
            pathOf('Type', $type),
            header_(nsOf('Type', $type), $doc . "interface {$class} extends \\" . NS . "\\Support\\TlObject\n{\n}\n"),
        );
    }
}

// 4b. Classi dei costruttori
/**
 * Espressione PHP che costruisce il valore di un campo a partire da $data in fromArray().
 *
 * @param array<string, mixed> $f
 */
function hydrationExpr(array $f): string
{
    $r = $f['r'];
    $get = "\$data['{$f['name']}']";
    $present = "isset({$get})";
    $optional = $f['optional'];

    return match ($r['kind']) {
        'int' => $optional ? "{$present} ? (int) {$get} : null" : "(int) ({$get} ?? 0)",
        'string' => $optional ? "{$present} ? (string) {$get} : null" : "(string) ({$get} ?? '')",
        'float' => $optional ? "{$present} ? (float) {$get} : null" : "(float) ({$get} ?? 0)",
        'bool' => $f['trueFlag'] || !$optional ? "(bool) ({$get} ?? false)" : "{$present} ? (bool) {$get} : null",
        'obj' => $optional
            ? "{$present} ? Hydrator::object({$get}, {$r['php']}::class) : null"
            : "Hydrator::object({$get} ?? null, {$r['php']}::class)",
        'vector' => vectorHydrationExpr($r, $get, $present, $optional),
        default => "Hydrator::deep({$get} ?? null)",
    };
}

/** @param array<string, mixed> $r */
function vectorHydrationExpr(array $r, string $get, string $present, bool $optional): string
{
    if ($r['item']['kind'] === 'obj') {
        return $optional
            ? "{$present} ? Hydrator::list({$get}, {$r['item']['php']}::class) : null"
            : "Hydrator::list({$get} ?? [], {$r['item']['php']}::class)";
    }

    return $optional ? "{$present} ? Hydrator::deep({$get}) : null" : "(array) Hydrator::deep({$get} ?? [])";
}

/**
 * I campi di un costruttore, con i parametri obbligatori prima di quelli con default (lo vuole PHP).
 *
 * @param array<string, mixed> $c
 * @param array<string, true> $types
 * @return array<int, array<string, mixed>>
 */
function constructorFields(array $c, array $types): array
{
    $fields = [];
    foreach ($c['params'] as $p) {
        $fields[] = $p + ['r' => resolveType($p['type'], $types), 'trueFlag' => $p['optional'] && $p['type'] === 'true'];
    }
    usort($fields, static fn (array $a, array $b): int => (int) $a['optional'] <=> (int) $b['optional']);

    return $fields;
}

/**
 * Riga di parametro del costruttore e default dei flag "true".
 *
 * @param array<string, mixed> $f
 */
function constructorParam(array $f): string
{
    $php = $f['r']['php'];
    $default = '';
    if ($f['trueFlag']) {
        $default = ' = false';
    } elseif ($f['optional']) {
        $php = $php === 'mixed' ? 'mixed' : '?' . $php;
        $default = ' = null';
    }

    return "        public {$php} \${$f['name']}{$default},";
}

/**
 * @param array<string, mixed> $c
 * @param array<string, mixed> $docs
 * @param array<int, string> $docParams
 */
function constructorDocBlock(array $c, array $docs, array $docParams): string
{
    $lines = ['/**', ' * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php', ' *'];
    if ($docs['desc'] !== '') {
        $lines[] = ' * ' . wrap($docs['desc'], ' * ');
        $lines[] = ' *';
    }
    $lines[] = " * @see https://docs.madelineproto.xyz/API_docs/constructors/{$c['tl']}.html";
    if ($docParams) {
        $lines[] = ' *';
        array_push($lines, ...$docParams);
    }
    $lines[] = ' */';

    return implode("\n", $lines);
}

/**
 * @param array<string, mixed> $c
 * @param array<string, true> $types
 * @param array<string, mixed> $docs
 */
function writeConstructor(array $c, array $types, array $docs): void
{
    [, $class] = splitName($c['tl']);

    $params = [];
    $assign = [];
    $docParams = [];
    $trueFlags = [];
    foreach (constructorFields($c, $types) as $f) {
        $n = $f['name'];
        if ($f['trueFlag']) {
            $trueFlags[] = $n;
        }
        $params[] = constructorParam($f);
        $docParams[] = docParam(docType($f['r']) . ($f['optional'] && !$f['trueFlag'] ? '|null' : ''), $n, $docs['params'][$n] ?? '');
        $assign[] = "            {$n}: " . hydrationExpr($f) . ',';
    }

    $flagConst = '[' . implode(', ', array_map(static fn (string $n): string => "'{$n}'", $trueFlags)) . ']';
    $ctor = $params ? "    public function __construct(\n" . implode("\n", $params) . "\n    ) {\n    }\n" : '';
    $from = $assign
        ? "        return new self(\n" . implode("\n", $assign) . "\n        );"
        : '        return new self();';

    $body = constructorDocBlock($c, $docs, $docParams) . "\n"
        . "final readonly class {$class} implements " . fqn('Type', $c['result']) . "\n{\n"
        . "    use ConstructorTrait;\n\n"
        . "    public const TL = '{$c['tl']}';\n"
        . "    public const FLAG_TRUE = {$flagConst};\n\n"
        . $ctor . ($ctor !== '' ? "\n" : '')
        . "    /** @param array<string, mixed> \$data */\n"
        . "    public static function fromArray(array \$data): self\n    {\n"
        . ($assign ? '' : "        unset(\$data);\n")
        . $from . "\n    }\n}\n";

    $uses = 'use ' . NS . "\\Support\\ConstructorTrait;\n" . ($assign ? 'use ' . NS . "\\Support\\Hydrator;\n" : '') . "\n";
    write(pathOf('Constructor', $c['tl']), header_(nsOf('Constructor', $c['tl']), $uses . $body));
}

/**
 * @param array<int, array> $constructors
 * @param array<string, true> $types
 * @param array<string, mixed> $ctorDocs
 * @param array<string, true> $seen
 * @return array<string, string> nome costruttore TL => classe
 */
function writeConstructors(array $constructors, array $types, array $ctorDocs, array &$seen): array
{
    $registry = [];
    foreach ($constructors as $c) {
        claim($seen, 'C:', 'costruttori', $c['tl']);
        $registry[$c['tl']] = fqn('Constructor', $c['tl']);
        writeConstructor($c, $types, $ctorDocs[$c['tl']] ?? ['desc' => '', 'params' => []]);
    }

    return $registry;
}

// 4c. Registry
/** @param array<string, string> $registry */
function writeRegistry(array $registry, string $layer): void
{
    ksort($registry);
    $entries = '';
    foreach ($registry as $tl => $class) {
        $entries .= "        '{$tl}' => {$class}::class,\n";
    }
    write(OUT . '/Registry.php', header_(NS, "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
        . " * Mappa nome costruttore TL (valore della chiave \"_\") -> classe in Tl\\Constructor.\n * Layer {$layer}.\n */\n"
        . "final class Registry\n{\n    /** @var array<string, class-string<Support\\TlObject>> */\n    public const CLASSES = [\n{$entries}    ];\n}\n"));
}
