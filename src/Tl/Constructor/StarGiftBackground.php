<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftBackground attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftBackground.html
 *
 * @param int $center_color
 * @param int $edge_color
 * @param int $text_color
 */
final readonly class StarGiftBackground implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftBackground
{
    use ConstructorTrait;

    public const TL = 'starGiftBackground';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $center_color,
        public int $edge_color,
        public int $text_color,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            center_color: (int) ($data['center_color'] ?? 0),
            edge_color: (int) ($data['edge_color'] ?? 0),
            text_color: (int) ($data['text_color'] ?? 0),
        );
    }
}
