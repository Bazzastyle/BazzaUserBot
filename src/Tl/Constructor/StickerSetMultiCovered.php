<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stickerset, with multiple stickers as preview
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerSetMultiCovered.html
 *
 * @param Type\StickerSet $set Stickerset
 * @param list<Type\Document> $covers Preview stickers
 */
final readonly class StickerSetMultiCovered implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered
{
    use ConstructorTrait;

    public const TL = 'stickerSetMultiCovered';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $set,
        public array $covers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            set: Hydrator::object($data['set'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class),
            covers: Hydrator::list($data['covers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
