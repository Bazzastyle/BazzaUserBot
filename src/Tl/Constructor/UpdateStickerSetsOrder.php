<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The order of stickersets was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStickerSetsOrder.html
 *
 * @param list<int> $order New sticker order by sticker ID
 * @param bool $masks Whether the updated stickers are mask stickers
 * @param bool $emojis Whether the updated stickers are custom emoji stickers
 */
final readonly class UpdateStickerSetsOrder implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStickerSetsOrder';
    public const FLAG_TRUE = ['masks', 'emojis'];

    public function __construct(
        public array $order,
        public bool $masks = false,
        public bool $emojis = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            order: (array) Hydrator::deep($data['order'] ?? []),
            masks: (bool) ($data['masks'] ?? false),
            emojis: (bool) ($data['emojis'] ?? false),
        );
    }
}
