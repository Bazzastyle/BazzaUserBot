<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stickerset preview with all stickers of the stickerset included.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerSetFullCovered.html
 *
 * @param Type\StickerSet $set Stickerset
 * @param list<Type\StickerPack> $packs Emoji information about every sticker in the stickerset
 * @param list<Type\StickerKeyword> $keywords Keywords for some or every sticker in the stickerset.
 * @param list<Type\Document> $documents Stickers
 */
final readonly class StickerSetFullCovered implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered
{
    use ConstructorTrait;

    public const TL = 'stickerSetFullCovered';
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
