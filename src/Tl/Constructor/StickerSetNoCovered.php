<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Just the stickerset information, with no previews.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerSetNoCovered.html
 *
 * @param Type\StickerSet $set Stickerset information.
 */
final readonly class StickerSetNoCovered implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered
{
    use ConstructorTrait;

    public const TL = 'stickerSetNoCovered';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $set,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            set: Hydrator::object($data['set'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class),
        );
    }
}
