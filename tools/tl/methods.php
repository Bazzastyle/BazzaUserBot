<?php

declare(strict_types=1);

// Parte di tools/generate-tl.php: Generazione dei wrapper dei metodi (Tl\Api\*) e della facade Api.

// 4d. Metodi, raggruppati per namespace
/**
 * @param array<string, mixed> $schema
 * @return array<string, array<string, array>> namespace => metodo => definizione
 */
function groupMethods(array $schema): array
{
    $byNamespace = [];
    foreach ($schema['methods'] as $m) {
        if ($m['generic'] || !str_contains($m['tl'], '.')) {
            continue; // invoke*, initConnection, ...: non sono chiamabili dall'utente
        }
        [$namespace, $method] = explode('.', $m['tl'], 2);
        $byNamespace[$namespace][$method] = $m;
    }
    ksort($byNamespace);

    return $byNamespace;
}

/**
 * MadelineProto compila da solo i parametri omessi: random_id casuale, interi/stringhe/vettori vuoti
 * (0, '', []). Restano obbligatori solo i parametri-oggetto (peer, filter, ...).
 *
 * @param array<string, mixed> $m
 * @param array<string, true> $types
 * @return array<int, array<string, mixed>>
 */
function methodFields(array $m, array $types): array
{
    $fields = [];
    foreach ($m['params'] as $p) {
        if ($p['name'] === 'random_id') {
            continue;
        }
        $r = resolveType($p['type'], $types);
        if ($r['kind'] !== 'obj') {
            $p['optional'] = true;
        }
        $fields[] = $p + ['r' => $r];
    }
    usort($fields, static fn (array $a, array $b): int => (int) $a['optional'] <=> (int) $b['optional']);

    return $fields;
}

/**
 * Tipo PHP e tipo del docblock di un parametro: MadelineProto accetta anche id/username/percorsi al posto
 * dell'oggetto TL (vedi i docs). "object" assorbe già l'interfaccia, quindi in quel caso non si ripete il tipo specifico.
 *
 * @param array<string, mixed> $r
 * @return array{0: string, 1: string}
 */
function methodParamTypes(array $r): array
{
    if ($r['kind'] !== 'obj') {
        return [$r['php'], docType($r)];
    }

    [$php, $docExtra] = match ($r['tl']) {
        'InputPeer', 'InputUser', 'InputChannel' => ['int|string|array|object', 'int|string|array|object'],
        'InputDocument', 'InputPhoto', 'InputMedia' => ['array|object', 'array|object'],
        'InputFile', 'InputEncryptedFile' => ['string|array|object', 'string|array|object'],
        'InputEncryptedChat' => ['int|array|object', 'int|array|object'],
        default => [$r['php'] . '|array', 'array'],
    };

    return [$php, docType($r) . '|' . $docExtra];
}

/** @param array<string, mixed> $result */
function methodReturnExpr(array $result, string $call): string
{
    return match ($result['kind']) {
        'int' => "(int) {$call}",
        'string' => "(string) {$call}",
        'float' => "(float) {$call}",
        'bool' => "(bool) {$call}",
        'obj' => "Hydrator::object({$call}, {$result['php']}::class)",
        'vector' => $result['item']['kind'] === 'obj'
            ? "Hydrator::list({$call}, {$result['item']['php']}::class)"
            : "(array) Hydrator::deep({$call})",
        default => "Hydrator::deep({$call})",
    };
}

/**
 * @param array<string, mixed> $m
 * @param array<string, mixed> $docs
 * @param array<string, mixed> $result
 * @param array<int, string> $docParams
 */
function methodDocBlock(array $m, array $docs, array $result, array $docParams): string
{
    $doc = "    /**\n";
    if ($docs['desc'] !== '') {
        $doc .= '     * ' . str_replace("\n *     ", "\n     *     ", wrap($docs['desc'], '     * ')) . "\n     *\n";
    }
    $doc .= "     * @see https://docs.madelineproto.xyz/API_docs/methods/{$m['tl']}.html\n     *\n";
    $doc .= implode("\n", array_map(static fn (string $l): string => '    ' . str_replace("\n *", "\n     *", $l), $docParams)) . "\n";

    return $doc . '     * @return ' . docType($result) . "\n     */\n";
}

/**
 * Codice (docblock compreso) del metodo di un wrapper di namespace.
 *
 * @param array<string, mixed> $m
 * @param array<string, true> $types
 * @param array<string, mixed> $docs
 */
function methodCode(string $namespace, string $method, array $m, array $types, array $docs): string
{
    $result = resolveType($m['result'], $types);

    $params = [];
    $required = [];
    $optional = [];
    $docParams = [];
    foreach (methodFields($m, $types) as $f) {
        $n = $f['name'];
        [$php, $docT] = methodParamTypes($f['r']);
        $desc = $docs['params'][$n] ?? '';

        if ($f['optional']) {
            $php = $php === 'mixed' ? 'mixed' : $php . '|null';
            $params[] = "{$php} \${$n} = null";
            $optional[] = "        if (\${$n} !== null) {\n            \$_args['{$n}'] = \${$n};\n        }";
            $docParams[] = docParam($docT . '|null', $n, $desc);
        } else {
            $params[] = "{$php} \${$n}";
            $required[] = "'{$n}' => \${$n}";
            $docParams[] = docParam($docT, $n, $desc);
        }
    }
    $params[] = 'array $_extra = []';
    $docParams[] = ' * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)';

    $call = "\$this->mp->{$namespace}->{$method}(...Hydrator::toWire(\$_args + \$_extra))";
    $paramBlock = "\n        " . implode(",\n        ", $params) . ",\n    ";

    return methodDocBlock($m, $docs, $result, $docParams)
        . "    public function {$method}({$paramBlock}): {$result['php']}\n    {\n"
        . '        $_args = [' . implode(', ', $required) . "];\n"
        . ($optional ? implode("\n", $optional) . "\n" : '')
        . "\n        return " . methodReturnExpr($result, $call) . ";\n    }\n\n";
}

/**
 * Scrive il wrapper Api\<Namespace> con tutti i suoi metodi.
 *
 * @param array<string, array> $methods
 * @param array<string, true> $types
 * @param array<string, mixed> $methodDocs
 */
function writeApiClass(string $namespace, array $methods, array $types, array $methodDocs, string $layer): void
{
    $class = ucfirst($namespace);
    $out = '';
    foreach ($methods as $method => $m) {
        $out .= methodCode($namespace, $method, $m, $types, $methodDocs[$m['tl']] ?? ['desc' => '', 'params' => []]);
    }

    $header = "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
        . " * Metodi TL del namespace \"{$namespace}\" (layer {$layer}), tipizzati. Wrapper di \$api->{$namespace}->...\n"
        . " * di MadelineProto: accetta e restituisce oggetti di Tl\\Type / Tl\\Constructor.\n */\n";
    write(
        OUT . "/Api/{$class}.php",
        header_(NS . '\\Api', 'use ' . NS . "\\Support\\Hydrator;\n\n" . $header
            . "final class {$class}\n{\n    public function __construct(private readonly object \$mp)\n    {\n    }\n\n"
            . rtrim($out) . "\n}\n"),
    );
}

// 4e. Facade Api
/** @param array<int, string> $namespaces */
function writeFacade(array $namespaces): void
{
    $props = [];
    $ctor = [];
    foreach ($namespaces as $namespace) {
        $class = ucfirst($namespace);
        $props[] = "    public readonly Api\\{$class} \${$namespace};";
        $ctor[] = "        \$this->{$namespace} = new Api\\{$class}(\$mp);";
    }

    write(OUT . '/Api.php', header_(NS, "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
        . " * Entry point dei metodi tipizzati. Uso: \$tl = new Api(\$context->api); \$tl->messages->getHistory(peer: ...).\n */\n"
        . "final class Api\n{\n" . implode("\n", $props) . "\n\n    /** @param object \$mp istanza MadelineProto (API o EventHandler) */\n    public function __construct(object \$mp)\n    {\n"
        . implode("\n", $ctor) . "\n    }\n}\n"));
}
