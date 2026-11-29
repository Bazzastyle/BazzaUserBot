<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a color palette that can be used in message accents ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.peerColorSet.html
 *
 * @param list<int> $colors A list of 1-3 colors in RGB format, describing the accent color.
 */
final readonly class PeerColorSet implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColorSet
{
    use ConstructorTrait;

    public const TL = 'help.peerColorSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $colors,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            colors: (array) Hydrator::deep($data['colors'] ?? []),
        );
    }
}
