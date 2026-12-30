<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * rect attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/rect.html
 *
 * @param int $x
 * @param int $y
 * @param int $w
 * @param int $h
 */
final readonly class Rect implements \Bazzastyle\BazzaUserBot\Tl\Type\Rect
{
    use ConstructorTrait;

    public const TL = 'rect';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $x,
        public int $y,
        public int $w,
        public int $h,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            x: (int) ($data['x'] ?? 0),
            y: (int) ($data['y'] ?? 0),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
        );
    }
}
