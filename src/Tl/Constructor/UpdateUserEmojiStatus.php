<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The emoji status of a certain user has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateUserEmojiStatus.html
 *
 * @param int $user_id User ID
 * @param Type\EmojiStatus $emoji_status New [emoji
 *     status](https://core.telegram.org/api/emoji-status)
 */
final readonly class UpdateUserEmojiStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateUserEmojiStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus $emoji_status,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            emoji_status: Hydrator::object($data['emoji_status'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class),
        );
    }
}
