<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Featured stickersets
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.featuredStickers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param int $count Total number of featured stickers
 * @param list<Type\StickerSetCovered> $sets Featured stickersets
 * @param list<int> $unread IDs of new featured stickersets
 * @param bool $premium Whether this is a premium stickerset
 */
final readonly class FeaturedStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers
{
    use ConstructorTrait;

    public const TL = 'messages.featuredStickers';
    public const FLAG_TRUE = ['premium'];

    public function __construct(
        public int $hash,
        public int $count,
        public array $sets,
        public array $unread,
        public bool $premium = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            count: (int) ($data['count'] ?? 0),
            sets: Hydrator::list($data['sets'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered::class),
            unread: (array) Hydrator::deep($data['unread'] ?? []),
            premium: (bool) ($data['premium'] ?? false),
        );
    }
}
