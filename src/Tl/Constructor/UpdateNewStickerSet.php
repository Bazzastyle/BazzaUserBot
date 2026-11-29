<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new stickerset was installed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewStickerSet.html
 *
 * @param Type\Messages\StickerSet $stickerset The installed stickerset
 */
final readonly class UpdateNewStickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewStickerSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet $stickerset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stickerset: Hydrator::object($data['stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class),
        );
    }
}
