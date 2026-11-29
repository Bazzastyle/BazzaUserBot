<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User left the group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatDeleteUser.html
 *
 * @param int $user_id Leaving user ID
 */
final readonly class MessageActionChatDeleteUser implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatDeleteUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
        );
    }
}
