<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stickerset with a single sticker as preview
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerSetCovered.html
 *
 * @param Type\StickerSet $set Stickerset
 * @param Type\Document $cover Preview
 */
final readonly class StickerSetCovered implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered
{
    use ConstructorTrait;

    public const TL = 'stickerSetCovered';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $set,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $cover,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            set: Hydrator::object($data['set'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class),
            cover: Hydrator::object($data['cover'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
