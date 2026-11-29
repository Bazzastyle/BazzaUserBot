<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat admin
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatParticipantAdmin.html
 *
 * @param int $user_id ID of a group member that is admin
 * @param int $inviter_id ID of the user that added the member to the group
 * @param int $date Date when the user was added
 * @param string|null $rank
 */
final readonly class ChatParticipantAdmin implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant
{
    use ConstructorTrait;

    public const TL = 'chatParticipantAdmin';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $inviter_id,
        public int $date,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            inviter_id: (int) ($data['inviter_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
