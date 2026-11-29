<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A participant has left, joined, was banned or admined in a channel or supergroup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelParticipant.html
 *
 * @param int $channel_id Channel ID
 * @param int $date Date of the event
 * @param int $actor_id User that triggered the change (inviter, admin that kicked the user, or the
 *     even the **user_id** itself)
 * @param int $user_id User that was affected by the change
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 * @param bool $via_chatlist Whether the participant joined using a [chat folder deep link
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 * @param Type\ChannelParticipant|null $prev_participant Previous participant status
 * @param Type\ChannelParticipant|null $new_participant New participant status
 * @param Type\ExportedChatInvite|null $invite Chat invite used to join the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 */
final readonly class UpdateChannelParticipant implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelParticipant';
    public const FLAG_TRUE = ['via_chatlist'];

    public function __construct(
        public int $channel_id,
        public int $date,
        public int $actor_id,
        public int $user_id,
        public int $qts,
        public bool $via_chatlist = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant $prev_participant = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant $new_participant = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            actor_id: (int) ($data['actor_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            qts: (int) ($data['qts'] ?? 0),
            via_chatlist: (bool) ($data['via_chatlist'] ?? false),
            prev_participant: isset($data['prev_participant']) ? Hydrator::object($data['prev_participant'], \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class) : null,
            new_participant: isset($data['new_participant']) ? Hydrator::object($data['new_participant'], \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class) : null,
            invite: isset($data['invite']) ? Hydrator::object($data['invite'], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class) : null,
        );
    }
}
