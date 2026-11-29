<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Archived stickersets
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.archivedStickers.html
 *
 * @param int $count Number of archived stickers
 * @param list<Type\StickerSetCovered> $sets Archived stickersets
 */
final readonly class ArchivedStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ArchivedStickers
{
    use ConstructorTrait;

    public const TL = 'messages.archivedStickers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $sets,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            sets: Hydrator::list($data['sets'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered::class),
        );
    }
}
