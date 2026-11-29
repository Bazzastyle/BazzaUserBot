<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Support;

/**
 * Radice di tutti i tipi TL generati: sia le interfacce astratte (Tl\Type\*) sia le
 * classi concrete (Tl\Constructor\*). Serializza nel formato array che MadelineProto
 * accetta come parametro, cioè con la chiave "_" (es. ['_' => 'inputPeerUser', ...]).
 */
interface TlObject extends \JsonSerializable
{
    /** @return array<string, mixed> */
    public function toArray(): array;
}
