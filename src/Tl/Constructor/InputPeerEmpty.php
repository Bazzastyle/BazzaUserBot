<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An empty constructor, no user or chat is defined.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerEmpty.html
 */
final readonly class InputPeerEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer
{
    use ConstructorTrait;

    public const TL = 'inputPeerEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
