<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Position on a photo where a mask should be placed when attaching stickers to media »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/maskCoords.html
 *
 * @param int $n Part of the face, relative to which the mask should be placed
 * @param float $x Shift by X-axis measured in widths of the mask scaled to the face size, from left
 *     to right. (For example, -1.0 will place the mask just to the left of the default
 *     mask position)
 * @param float $y Shift by Y-axis measured in widths of the mask scaled to the face size, from left
 *     to right. (For example, -1.0 will place the mask just below the default mask
 *     position)
 * @param float $zoom Mask scaling coefficient. (For example, 2.0 means a doubled size)
 */
final readonly class MaskCoords implements \Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords
{
    use ConstructorTrait;

    public const TL = 'maskCoords';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $n,
        public float $x,
        public float $y,
        public float $zoom,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            n: (int) ($data['n'] ?? 0),
            x: (float) ($data['x'] ?? 0),
            y: (float) ($data['y'] ?? 0),
            zoom: (float) ($data['zoom'] ?? 0),
        );
    }
}
