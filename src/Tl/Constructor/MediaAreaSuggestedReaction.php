<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a reaction bubble.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaSuggestedReaction.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The coordinates of the media area corresponding to
 *     the reaction button.
 * @param Type\Reaction $reaction The reaction that should be sent when this area is clicked.
 * @param bool $dark Whether the reaction bubble has a dark background.
 * @param bool $flipped Whether the reaction bubble is mirrored (see [here
 *     »](https://core.telegram.org/api/stories#reactions) for more info).
 */
final readonly class MediaAreaSuggestedReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'mediaAreaSuggestedReaction';
    public const FLAG_TRUE = ['dark', 'flipped'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
        public bool $dark = false,
        public bool $flipped = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            dark: (bool) ($data['dark'] ?? false),
            flipped: (bool) ($data['flipped'] ?? false),
        );
    }
}
