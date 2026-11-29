<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recently used stickers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.recentStickers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\StickerPack> $packs Emojis associated to stickers
 * @param list<Type\Document> $stickers Recent stickers
 * @param list<int> $dates When was each sticker last used
 */
final readonly class RecentStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\RecentStickers
{
    use ConstructorTrait;

    public const TL = 'messages.recentStickers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $packs,
        public array $stickers,
        public array $dates,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            packs: Hydrator::list($data['packs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerPack::class),
            stickers: Hydrator::list($data['stickers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            dates: (array) Hydrator::deep($data['dates'] ?? []),
        );
    }
}
