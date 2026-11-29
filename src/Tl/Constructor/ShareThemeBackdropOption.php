<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * shareThemeBackdropOption attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/shareThemeBackdropOption.html
 *
 * @param int $backdrop_id
 * @param string $name
 * @param int $center_color
 * @param int $edge_color
 * @param int $pattern_color
 * @param int $text_color
 */
final readonly class ShareThemeBackdropOption implements \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdropOption
{
    use ConstructorTrait;

    public const TL = 'shareThemeBackdropOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $backdrop_id,
        public string $name,
        public int $center_color,
        public int $edge_color,
        public int $pattern_color,
        public int $text_color,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            backdrop_id: (int) ($data['backdrop_id'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            center_color: (int) ($data['center_color'] ?? 0),
            edge_color: (int) ($data['edge_color'] ?? 0),
            pattern_color: (int) ($data['pattern_color'] ?? 0),
            text_color: (int) ($data['text_color'] ?? 0),
        );
    }
}
