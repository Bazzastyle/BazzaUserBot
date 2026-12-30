<?php

declare(strict_types=1);

// Parte di tools/generate-tl.php: Nomi, tipi PHP e percorsi dei file generati.

const NS = 'Bazzastyle\\BazzaUserBot\\Tl';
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
