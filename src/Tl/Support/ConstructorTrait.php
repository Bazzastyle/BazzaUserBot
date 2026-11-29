<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Support;

/**
 * Logica comune dei costruttori TL generati. La classe che lo usa definisce
 * le costanti TL (nome del costruttore) e FLAG_TRUE (campi booleani "flags.N?true",
 * che si omettono dall'array quando sono false).
 */
trait ConstructorTrait
{
    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $out = ['_' => static::TL];

        foreach (get_object_vars($this) as $key => $value) {
            if ($value === null || ($value === false && in_array($key, static::FLAG_TRUE, true))) {
                continue;
            }
            $out[$key] = Hydrator::toWire($value);
        }

        return $out;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
