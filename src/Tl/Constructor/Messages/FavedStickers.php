<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Favorited stickers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.favedStickers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\StickerPack> $packs Emojis associated to stickers
 * @param list<Type\Document> $stickers Favorited stickers
 */
final readonly class FavedStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FavedStickers
{
    use ConstructorTrait;

    public const TL = 'messages.favedStickers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $packs,
        public array $stickers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            packs: Hydrator::list($data['packs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerPack::class),
            stickers: Hydrator::list($data['stickers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
