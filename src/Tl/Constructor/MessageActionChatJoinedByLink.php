<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user joined the chat via an invite link
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatJoinedByLink.html
 *
 * @param int $inviter_id ID of the user that created the invite link
 */
final readonly class MessageActionChatJoinedByLink implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatJoinedByLink';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $inviter_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            inviter_id: (int) ($data['inviter_id'] ?? 0),
        );
    }
}
