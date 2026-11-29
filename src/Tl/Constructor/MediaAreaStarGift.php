<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaStarGift.html
 *
 * @param Type\MediaAreaCoordinates $coordinates Coordinates of the media area.
 * @param string $slug `slug` from
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html).`slug`,
 *     that can be resolved as [specified here
 *     »](https://core.telegram.org/api/gifts#sharing-and-getting-info-about-a-collectible-gift).
 */
final readonly class MediaAreaStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'mediaAreaStarGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
