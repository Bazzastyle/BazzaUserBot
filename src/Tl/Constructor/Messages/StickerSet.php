<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stickerset and stickers inside it
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.stickerSet.html
 *
 * @param Type\StickerSet $set The stickerset
 * @param list<Type\StickerPack> $packs Emoji info for stickers
 * @param list<Type\StickerKeyword> $keywords Keywords for some or every sticker in the stickerset.
 * @param list<Type\Document> $documents Stickers in stickerset
 */
final readonly class StickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
{
    use ConstructorTrait;

    public const TL = 'messages.stickerSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $set,
        public array $packs,
        public array $keywords,
        public array $documents,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            set: Hydrator::object($data['set'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class),
            packs: Hydrator::list($data['packs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerPack::class),
            keywords: Hydrator::list($data['keywords'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerKeyword::class),
            documents: Hydrator::list($data['documents'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
