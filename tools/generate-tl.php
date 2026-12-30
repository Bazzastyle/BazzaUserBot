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

const NS = 'Bazzastyle\\BazzaUserBot\\Tl';
$opts = getopt('', ['schema::', 'docs::', 'out::']);
define('OUT', rtrim((string) ($opts['out'] ?? __DIR__ . '/../src/Tl'), '/'));
$schemaPath = $opts['schema'] ?? null;
if ($schemaPath === null) {
    foreach ([__DIR__ . '/../vendor/danog/madelineproto/src', __DIR__ . '/../../../danog/madelineproto/src'] as $dir) {
        $found = glob($dir . '/TL_telegram_v*.tl');
        if ($found) {
            $schemaPath = end($found);
            break;
        }
    }
}
if ($schemaPath === null || !is_file($schemaPath)) {
    fwrite(STDERR, "Schema TL non trovato: passa --schema=/path/TL_telegram_vNNN.tl\n");
    exit(1);
}
$docsDir = $opts['docs'] ?? null;
$layer = preg_match('/_v(\d+)\.tl$/', $schemaPath, $m) ? $m[1] : '?';

// ---------------------------------------------------------------------------------------------
// 1. Parsing dello schema
// ---------------------------------------------------------------------------------------------

const BUILTIN_CONSTRUCTORS = ['boolFalse', 'boolTrue', 'true', 'vector', 'null'];
const RESERVED = [
    'abstract', 'and', 'array', 'as', 'bool', 'break', 'callable', 'case', 'catch', 'class', 'clone', 'const',
    'continue', 'declare', 'default', 'do', 'echo', 'else', 'elseif', 'empty', 'enddeclare', 'endfor',
    'endforeach', 'endif', 'endswitch', 'endwhile', 'enum', 'eval', 'exit', 'extends', 'false', 'final',
    'finally', 'float', 'fn', 'for', 'foreach', 'function', 'global', 'goto', 'if', 'implements', 'include',
    'instanceof', 'insteadof', 'int', 'interface', 'isset', 'iterable', 'list', 'match', 'mixed', 'namespace',
    'never', 'new', 'null', 'object', 'or', 'parent', 'print', 'private', 'protected', 'public', 'readonly',
    'require', 'return', 'self', 'static', 'string', 'switch', 'throw', 'trait', 'true', 'try', 'unset', 'use',
    'var', 'void', 'while', 'xor', 'yield',
];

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
        if ($line === '') {
            continue;
        }
        if (str_starts_with($line, '---')) {
            $inFunctions = $line === '---functions---';
            continue;
        }
        if (!preg_match('/^([\w.]+)#([0-9a-f]+)\s*(.*?)\s*=\s*([\w.<>!%]+);$/', $line, $m)) {
            continue;
        }

        [, $name, $id, $paramString, $result] = $m;
        $params = [];
        $generic = false;
        foreach (preg_split('/\s+/', $paramString, -1, PREG_SPLIT_NO_EMPTY) as $token) {
            if ($token[0] === '{') {
                $generic = true;
                continue;
            }
            if (!str_contains($token, ':')) {
                continue;
            }
            [$pname, $ptype] = explode(':', $token, 2);
            if ($ptype === '#') {
                continue; // campo dei flag: MadelineProto lo calcola da solo
            }
            $optional = false;
            if (preg_match('/^flags\d*\.(\d+)\?(.+)$/', $ptype, $fm)) {
                $optional = true;
                $ptype = $fm[2];
            }
            $params[] = ['name' => $pname, 'type' => ltrim($ptype, '%'), 'optional' => $optional];
        }

        $entry = ['tl' => $name, 'id' => $id, 'params' => $params, 'result' => ltrim($result, '%'), 'generic' => $generic];
        if ($inFunctions) {
            $methods[] = $entry;
        } else {
            $constructors[] = $entry;
        }
    }

    return ['constructors' => $constructors, 'methods' => $methods];
}

// ---------------------------------------------------------------------------------------------
// 2. Descrizioni dalla documentazione (opzionali)
// ---------------------------------------------------------------------------------------------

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
        if ($name === 'index') {
            continue;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES);
        $desc = '';
        $params = [];
        $descLast = false; // true se la colonna "Description" è l'ultima (metodi)
        foreach ($lines as $line) {
            if ($desc === '' && preg_match('/^description:\s*"(.*)"\s*$/', $line, $m)) {
                $desc = cleanDoc(stripcslashes($m[1]));
            }
            if (preg_match('/^\|\s*Name\s*\|/', $line)) {
                $descLast = (bool) preg_match('/Description\s*\|\s*Required/', $line);
                continue;
            }
            if (!str_starts_with($line, '|') || str_starts_with($line, '|--')) {
                continue;
            }
            $cells = explode('|', trim($line, '|'));
            if (count($cells) < 4) {
                continue;
            }
            $pname = str_replace('\\_', '_', trim($cells[0]));
            $rest = array_slice($cells, 2);
            $text = $descLast ? implode('|', array_slice($rest, 0, -1)) : implode('|', array_slice($rest, 1));
            $params[$pname] = cleanDoc($text);
        }
        $out[$name] = ['desc' => $desc, 'params' => $params];
    }

    return $out;
}

// ---------------------------------------------------------------------------------------------
// 3. Nomi e tipi
// ---------------------------------------------------------------------------------------------

/** "messages.dialogs" -> [['Messages'], 'Dialogs'] ; "inputPeerUser" -> [[], 'InputPeerUser'] */
function splitName(string $tl): array
{
    $parts = explode('.', $tl);
    $class = ucfirst(array_pop($parts));
    $class = in_array(strtolower($class), RESERVED, true) ? $class . '_' : $class;

    return [array_map('ucfirst', $parts), $class];
}

function fqn(string $kind, string $tl): string
{
    [$ns, $class] = splitName($tl);

    return '\\' . implode('\\', array_merge([NS, $kind], $ns, [$class]));
}

/**
 * @param array<string, true> $types
 * @return array{kind: string, php: string, tl?: string, item?: array}
 */
function resolveType(string $t, array $types): array
{
    if (preg_match('/^[Vv]ector<(.+)>$/', $t, $m)) {
        return ['kind' => 'vector', 'php' => 'array', 'item' => resolveType($m[1], $types)];
    }

    return match ($t) {
        'int', 'long' => ['kind' => 'int', 'php' => 'int'],
        'string', 'bytes', 'int128', 'int256' => ['kind' => 'string', 'php' => 'string'],
        'double' => ['kind' => 'float', 'php' => 'float'],
        'Bool', 'true' => ['kind' => 'bool', 'php' => 'bool'],
        default => isset($types[$t])
            ? ['kind' => 'obj', 'php' => fqn('Type', $t), 'tl' => $t]
            : ['kind' => 'mixed', 'php' => 'mixed'],
    };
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

function write(string $path, string $content): void
{
    @mkdir(dirname($path), 0775, true);
    file_put_contents($path, $content);
}

function header_(string $ns, string $doc): string
{
    return "<?php\n\ndeclare(strict_types=1);\n\nnamespace {$ns};\n\n" . $doc;
}

function nsOf(string $kind, string $tl): string
{
    [$ns] = splitName($tl);

    return implode('\\', array_merge([NS, $kind], $ns));
}

function pathOf(string $kind, string $tl): string
{
    [$ns, $class] = splitName($tl);

    return OUT . '/' . implode('/', array_merge([$kind], $ns, [$class . '.php']));
}

// ---------------------------------------------------------------------------------------------
// 4. Generazione
// ---------------------------------------------------------------------------------------------

$schema = parseSchema($schemaPath);
$ctorDocs = parseDocs($docsDir, 'constructors');
$methodDocs = parseDocs($docsDir, 'methods');

$constructors = array_values(array_filter($schema['constructors'], static fn (array $c): bool => !in_array($c['tl'], BUILTIN_CONSTRUCTORS, true)));

$types = [];
foreach ($constructors as $c) {
    $types[$c['result']] = true;
}
foreach (['Bool', 'Null'] as $builtin) {
    unset($types[$builtin]);
}

// pulizia: si rigenera tutto
foreach (['Type', 'Constructor', 'Api'] as $dir) {
    if (is_dir(OUT . '/' . $dir)) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(OUT . '/' . $dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
    }
}

$seen = [];

// 4a. Interfacce dei tipi
foreach (array_keys($types) as $type) {
    $key = strtolower('T:' . $type);
    if (isset($seen[$key])) {
        fwrite(STDERR, "Collisione di nomi (case-insensitive) tra tipi: {$type}\n");
        exit(1);
    }
    $seen[$key] = true;

    [, $class] = splitName($type);
    $doc = "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
        . " * Tipo TL \"{$type}\": implementato dai costruttori in Tl\\Constructor.\n *\n"
        . " * @see https://docs.madelineproto.xyz/API_docs/types/{$type}.html\n */\n";
    write(
        pathOf('Type', $type),
        header_(nsOf('Type', $type), $doc . "interface {$class} extends \\" . NS . "\\Support\\TlObject\n{\n}\n"),
    );
}

// 4b. Classi dei costruttori
$registry = [];
foreach ($constructors as $c) {
    $key = strtolower('C:' . $c['tl']);
    if (isset($seen[$key])) {
        fwrite(STDERR, "Collisione di nomi (case-insensitive) tra costruttori: {$c['tl']}\n");
        exit(1);
    }
    $seen[$key] = true;
    $registry[$c['tl']] = fqn('Constructor', $c['tl']);

    [, $class] = splitName($c['tl']);
    $docs = $ctorDocs[$c['tl']] ?? ['desc' => '', 'params' => []];

    $fields = [];
    foreach ($c['params'] as $p) {
        $r = resolveType($p['type'], $types);
        $isTrueFlag = $p['optional'] && $p['type'] === 'true';
        $fields[] = $p + ['r' => $r, 'trueFlag' => $isTrueFlag];
    }
    // PHP vuole i parametri obbligatori prima di quelli con default
    usort($fields, static fn (array $a, array $b): int => (int) $a['optional'] <=> (int) $b['optional']);

    $params = [];
    $assign = [];
    $docParams = [];
    $trueFlags = [];
    foreach ($fields as $f) {
        $r = $f['r'];
        $n = $f['name'];
        $php = $r['php'];
        $default = '';
        if ($f['trueFlag']) {
            $trueFlags[] = $n;
            $default = ' = false';
        } elseif ($f['optional']) {
            $php = $php === 'mixed' ? 'mixed' : '?' . $php;
            $default = ' = null';
        }
        $params[] = "        public {$php} \${$n}{$default},";
        $docParams[] = docParam(docType($r) . ($f['optional'] && !$f['trueFlag'] ? '|null' : ''), $n, $docs['params'][$n] ?? '');

        $get = "\$data['{$n}']";
        $present = "isset({$get})";
        $expr = match ($r['kind']) {
            'int' => $f['optional'] ? "{$present} ? (int) {$get} : null" : "(int) ({$get} ?? 0)",
            'string' => $f['optional'] ? "{$present} ? (string) {$get} : null" : "(string) ({$get} ?? '')",
            'float' => $f['optional'] ? "{$present} ? (float) {$get} : null" : "(float) ({$get} ?? 0)",
            'bool' => $f['trueFlag'] ? "(bool) ({$get} ?? false)" : ($f['optional'] ? "{$present} ? (bool) {$get} : null" : "(bool) ({$get} ?? false)"),
            'obj' => $f['optional']
                ? "{$present} ? Hydrator::object({$get}, {$r['php']}::class) : null"
                : "Hydrator::object({$get} ?? null, {$r['php']}::class)",
            'vector' => $r['item']['kind'] === 'obj'
                ? ($f['optional']
                    ? "{$present} ? Hydrator::list({$get}, {$r['item']['php']}::class) : null"
                    : "Hydrator::list({$get} ?? [], {$r['item']['php']}::class)")
                : ($f['optional'] ? "{$present} ? Hydrator::deep({$get}) : null" : "(array) Hydrator::deep({$get} ?? [])"),
            default => "Hydrator::deep({$get} ?? null)",
        };
        $assign[] = "            {$n}: {$expr},";
    }

    $docLines = ["/**", " * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php", " *"];
    if ($docs['desc'] !== '') {
        $docLines[] = ' * ' . wrap($docs['desc'], ' * ');
        $docLines[] = ' *';
    }
    $docLines[] = " * @see https://docs.madelineproto.xyz/API_docs/constructors/{$c['tl']}.html";
    if ($docParams) {
        $docLines[] = ' *';
        array_push($docLines, ...$docParams);
    }
    $docLines[] = ' */';

    $flagConst = '[' . implode(', ', array_map(static fn (string $n): string => "'{$n}'", $trueFlags)) . ']';
    $ctor = $params ? "    public function __construct(\n" . implode("\n", $params) . "\n    ) {\n    }\n" : '';
    $from = $assign
        ? "        return new self(\n" . implode("\n", $assign) . "\n        );"
        : '        return new self();';

    $typeIface = fqn('Type', $c['result']);
    $body = implode("\n", $docLines) . "\n"
        . "final readonly class {$class} implements {$typeIface}\n{\n"
        . "    use ConstructorTrait;\n\n"
        . "    public const TL = '{$c['tl']}';\n"
        . "    public const FLAG_TRUE = {$flagConst};\n\n"
        . $ctor . ($ctor !== '' ? "\n" : '')
        . "    /** @param array<string, mixed> \$data */\n"
        . "    public static function fromArray(array \$data): self\n    {\n"
        . ($assign ? '' : "        unset(\$data);\n")
        . $from . "\n    }\n}\n";

    $uses = "use " . NS . "\\Support\\ConstructorTrait;\n" . ($assign ? 'use ' . NS . "\\Support\\Hydrator;\n" : '') . "\n";
    write(pathOf('Constructor', $c['tl']), header_(nsOf('Constructor', $c['tl']), $uses . $body));
}

// 4c. Registry
ksort($registry);
$entries = '';
foreach ($registry as $tl => $class) {
    $entries .= "        '{$tl}' => {$class}::class,\n";
}
write(OUT . '/Registry.php', header_(NS, "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
    . " * Mappa nome costruttore TL (valore della chiave \"_\") -> classe in Tl\\Constructor.\n * Layer {$layer}.\n */\n"
    . "final class Registry\n{\n    /** @var array<string, class-string<Support\\TlObject>> */\n    public const CLASSES = [\n{$entries}    ];\n}\n"));

// 4d. Metodi, raggruppati per namespace
$byNamespace = [];
foreach ($schema['methods'] as $m) {
    if ($m['generic'] || !str_contains($m['tl'], '.')) {
        continue; // invoke*, initConnection, ...: non sono chiamabili dall'utente
    }
    [$namespace, $method] = explode('.', $m['tl'], 2);
    $byNamespace[$namespace][$method] = $m;
}
ksort($byNamespace);

$apiProps = [];
$apiCtor = [];
$totalMethods = 0;

foreach ($byNamespace as $namespace => $methods) {
    $class = ucfirst($namespace);
    $apiProps[] = "    public readonly Api\\{$class} \${$namespace};";
    $apiCtor[] = "        \$this->{$namespace} = new Api\\{$class}(\$mp);";

    $out = '';
    foreach ($methods as $method => $m) {
        $totalMethods++;
        $docs = $methodDocs[$m['tl']] ?? ['desc' => '', 'params' => []];
        $result = resolveType($m['result'], $types);

        // MadelineProto compila da solo i parametri omessi: random_id casuale, interi/stringhe/vettori vuoti
        // (0, '', []). Restano obbligatori solo i parametri-oggetto (peer, filter, ...).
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

        $params = [];
        $required = [];
        $optional = [];
        $docParams = [];
        foreach ($fields as $f) {
            $r = $f['r'];
            $n = $f['name'];

            $php = $r['php'];
            $docT = docType($r);
            if ($r['kind'] === 'obj') {
                // MadelineProto accetta anche id/username/percorsi al posto dell'oggetto TL (vedi i docs).
                // "object" assorbe già l'interfaccia, quindi in quel caso non si ripete il tipo specifico.
                [$php, $docExtra] = match ($r['tl']) {
                    'InputPeer', 'InputUser', 'InputChannel' => ['int|string|array|object', 'int|string|array|object'],
                    'InputDocument', 'InputPhoto', 'InputMedia' => ['array|object', 'array|object'],
                    'InputFile', 'InputEncryptedFile' => ['string|array|object', 'string|array|object'],
                    'InputEncryptedChat' => ['int|array|object', 'int|array|object'],
                    default => [$r['php'] . '|array', 'array'],
                };
                $docT = docType($r) . '|' . $docExtra;
            }

            if ($f['optional']) {
                $php = $php === 'mixed' ? 'mixed' : $php . '|null';
                $params[] = "{$php} \${$n} = null";
                $optional[] = "        if (\${$n} !== null) {\n            \$_args['{$n}'] = \${$n};\n        }";
                $docParams[] = docParam($docT . '|null', $n, $docs['params'][$n] ?? '');
            } else {
                $params[] = "{$php} \${$n}";
                $required[] = "'{$n}' => \${$n}";
                $docParams[] = docParam($docT, $n, $docs['params'][$n] ?? '');
            }
        }
        $params[] = 'array $_extra = []';
        $docParams[] = ' * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)';

        $returnPhp = $result['php'];
        $call = "\$this->mp->{$namespace}->{$method}(...Hydrator::toWire(\$_args + \$_extra))";
        $ret = match ($result['kind']) {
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

        $doc = "    /**\n";
        if ($docs['desc'] !== '') {
            $doc .= '     * ' . str_replace("\n *     ", "\n     *     ", wrap($docs['desc'], '     * ')) . "\n     *\n";
        }
        $doc .= "     * @see https://docs.madelineproto.xyz/API_docs/methods/{$m['tl']}.html\n     *\n";
        $doc .= implode("\n", array_map(static fn (string $l): string => '    ' . str_replace("\n *", "\n     *", $l), $docParams)) . "\n";
        $doc .= '     * @return ' . docType($result) . "\n     */\n";

        $paramBlock = "\n        " . implode(",\n        ", $params) . ",\n    ";
        $out .= $doc
            . "    public function {$method}({$paramBlock}): {$returnPhp}\n    {\n"
            . '        $_args = [' . implode(', ', $required) . "];\n"
            . ($optional ? implode("\n", $optional) . "\n" : '')
            . "\n        return {$ret};\n    }\n\n";
    }

    $header = "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
        . " * Metodi TL del namespace \"{$namespace}\" (layer {$layer}), tipizzati. Wrapper di \$api->{$namespace}->...\n"
        . " * di MadelineProto: accetta e restituisce oggetti di Tl\\Type / Tl\\Constructor.\n */\n";
    write(
        OUT . "/Api/{$class}.php",
        header_(NS . '\\Api', "use " . NS . "\\Support\\Hydrator;\n\n" . $header
            . "final class {$class}\n{\n    public function __construct(private readonly object \$mp)\n    {\n    }\n\n"
            . rtrim($out) . "\n}\n"),
    );
}

// 4e. Facade Api
write(OUT . '/Api.php', header_(NS, "/**\n * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php\n *\n"
    . " * Entry point dei metodi tipizzati. Uso: \$tl = new Api(\$context->api); \$tl->messages->getHistory(peer: ...).\n */\n"
    . "final class Api\n{\n" . implode("\n", $apiProps) . "\n\n    /** @param object \$mp istanza MadelineProto (API o EventHandler) */\n    public function __construct(object \$mp)\n    {\n"
    . implode("\n", $apiCtor) . "\n    }\n}\n"));

printf("Layer %s: %d tipi, %d costruttori, %d metodi in %d namespace.\n", $layer, count($types), count($registry), $totalMethods, count($byNamespace));
if ($docsDir === null) {
    echo "(nessuna documentazione: passa --docs=.../docs/API_docs per le descrizioni)\n";
}
