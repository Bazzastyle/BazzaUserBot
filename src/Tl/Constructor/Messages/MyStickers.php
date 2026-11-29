<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of stickersets owned by the current account ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.myStickers.html
 *
 * @param int $count Total number of owned stickersets.
 * @param list<Type\StickerSetCovered> $sets Stickersets
 */
final readonly class MyStickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MyStickers
{
    use ConstructorTrait;

    public const TL = 'messages.myStickers';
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
