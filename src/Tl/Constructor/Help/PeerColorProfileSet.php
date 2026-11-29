<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a color palette that can be used in profile pages ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.peerColorProfileSet.html
 *
 * @param list<int> $palette_colors A list of 1-2 colors in RGB format, shown in the color palette
 *     settings to describe the current palette.
 * @param list<int> $bg_colors A list of 1-2 colors in RGB format describing the colors used to
 *     generate the actual background used in the profile page.
 * @param list<int> $story_colors A list of 2 colors in RGB format describing the colors of the
 *     gradient used for the unread active story indicator around the
 *     profile photo.
 */
final readonly class PeerColorProfileSet implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PeerColorSet
{
    use ConstructorTrait;

    public const TL = 'help.peerColorProfileSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $palette_colors,
        public array $bg_colors,
        public array $story_colors,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            palette_colors: (array) Hydrator::deep($data['palette_colors'] ?? []),
            bg_colors: (array) Hydrator::deep($data['bg_colors'] ?? []),
            story_colors: (array) Hydrator::deep($data['story_colors'] ?? []),
        );
    }
}
