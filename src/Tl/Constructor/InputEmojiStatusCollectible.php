<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An owned collectible gift » as emoji status: can only be used in account.updateEmojiStatus, is
 *     never returned by the API.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEmojiStatusCollectible.html
 *
 * @param int $collectible_id ID of the collectible (from
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html).`id`).
 * @param int|null $until If set, the emoji status will be active until the specified unixtime.
 */
final readonly class InputEmojiStatusCollectible implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus
{
    use ConstructorTrait;

    public const TL = 'inputEmojiStatusCollectible';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $collectible_id,
        public ?int $until = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collectible_id: (int) ($data['collectible_id'] ?? 0),
            until: isset($data['until']) ? (int) $data['until'] : null,
        );
    }
}
