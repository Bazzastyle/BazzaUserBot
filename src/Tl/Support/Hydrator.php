<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Support;

use Bazzastyle\BazzaUserBot\Tl\Registry;

/**
 * Converte tra gli array di MadelineProto e gli oggetti tipizzati generati in Tl\Constructor.
 * Il discriminante è la chiave "_" (nome del costruttore TL), mappata da Tl\Registry.
 */
final class Hydrator
{
    private function __construct()
    {
    }

    /**
     * Costruisce l'oggetto per un array con "_".
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): TlObject
    {
        $tl = $data['_'] ?? null;
        $class = is_string($tl) ? (Registry::CLASSES[$tl] ?? null) : null;
        if ($class === null) {
            throw new TlException(sprintf('Costruttore TL sconosciuto: %s', is_string($tl) ? $tl : '(manca la chiave "_")'));
        }

        return $class::fromArray($data);
    }

    /**
     * Garantisce che $value sia un oggetto che implementa $type, idratandolo se è un array.
     *
     * @template T of object
     * @param class-string<T> $type
     * @return T
     */
    public static function object(mixed $value, string $type): object
    {
        if (is_array($value)) {
            $value = self::fromArray($value);
        }

        if (!$value instanceof $type) {
            throw new TlException(sprintf('Atteso %s, ricevuto %s', $type, get_debug_type($value)));
        }

        return $value;
    }

    /**
     * @template T of object
     * @param class-string<T> $type
     * @return list<T>
     */
    public static function list(mixed $values, string $type): array
    {
        $out = [];
        foreach ((array) $values as $value) {
            $out[] = self::object($value, $type);
        }

        return $out;
    }

    /** Idrata ricorsivamente ogni array con "_" trovato in un valore di forma libera. */
    public static function deep(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        if (isset($value['_']) && is_string($value['_']) && isset(Registry::CLASSES[$value['_']])) {
            return self::fromArray($value);
        }

        return array_map(self::deep(...), $value);
    }

    /** Converte ricorsivamente gli oggetti TL in array pronti per MadelineProto. */
    public static function toWire(mixed $value): mixed
    {
        if ($value instanceof TlObject) {
            return $value->toArray();
        }

        if (is_array($value)) {
            return array_map(self::toWire(...), $value);
        }

        return $value;
    }
}
