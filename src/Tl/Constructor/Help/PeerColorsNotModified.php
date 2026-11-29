<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of color palettes has not changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.peerColorsNotModified.html
 */
final readonly class PeerColorsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColors
{
    use ConstructorTrait;

    public const TL = 'help.peerColorsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
