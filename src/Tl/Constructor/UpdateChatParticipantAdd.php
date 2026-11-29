<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New group member.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipantAdd.html
 *
 * @param int $chat_id Group ID
 * @param int $user_id ID of the new member
 * @param int $inviter_id ID of the user, who added member to the group
 * @param int $date When was the participant added
 * @param int $version Chat version number
 */
final readonly class UpdateChatParticipantAdd implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipantAdd';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $user_id,
        public int $inviter_id,
        public int $date,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            inviter_id: (int) ($data['inviter_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
