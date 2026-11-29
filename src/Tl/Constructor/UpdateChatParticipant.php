<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user has joined or left a specific chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipant.html
 *
 * @param int $chat_id [Chat](https://core.telegram.org/api/channel) ID
 * @param int $date When did this event occur
 * @param int $actor_id User that triggered the change (inviter, admin that kicked the user, or the
 *     even the **user_id** itself)
 * @param int $user_id User that was affected by the change
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 * @param Type\ChatParticipant|null $prev_participant Previous participant info (empty if this
 *     participant just joined)
 * @param Type\ChatParticipant|null $new_participant New participant info (empty if this participant
 *     just left)
 * @param Type\ExportedChatInvite|null $invite The invite that was used to join the group
 */
final readonly class UpdateChatParticipant implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipant';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $date,
        public int $actor_id,
        public int $user_id,
        public int $qts,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant $prev_participant = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant $new_participant = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            actor_id: (int) ($data['actor_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            qts: (int) ($data['qts'] ?? 0),
            prev_participant: isset($data['prev_participant']) ? Hydrator::object($data['prev_participant'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant::class) : null,
            new_participant: isset($data['new_participant']) ? Hydrator::object($data['new_participant'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant::class) : null,
            invite: isset($data['invite']) ? Hydrator::object($data['invite'], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class) : null,
        );
    }
}
