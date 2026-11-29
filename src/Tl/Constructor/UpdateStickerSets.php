<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Installed stickersets have changed, the client should refetch them as described in the docs.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStickerSets.html
 *
 * @param bool $masks Whether mask stickersets have changed
 * @param bool $emojis Whether the list of installed [custom emoji
 *     stickersets](https://core.telegram.org/api/custom-emoji) has changed
 */
final readonly class UpdateStickerSets implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStickerSets';
    public const FLAG_TRUE = ['masks', 'emojis'];

    public function __construct(
        public bool $masks = false,
        public bool $emojis = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            masks: (bool) ($data['masks'] ?? false),
            emojis: (bool) ($data['emojis'] ?? false),
        );
    }
}
