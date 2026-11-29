<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about all installed stickers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.allStickers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\StickerSet> $sets All stickersets
 */
final readonly class AllStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers
{
    use ConstructorTrait;

    public const TL = 'messages.allStickers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $sets,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            sets: Hydrator::list($data['sets'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class),
        );
    }
}
