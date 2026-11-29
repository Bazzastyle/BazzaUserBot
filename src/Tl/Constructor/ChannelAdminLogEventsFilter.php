<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Filter only certain admin log events
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventsFilter.html
 *
 * @param bool $join [Join
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantJoin.html),
 *     including [joins using invite
 *     links](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantJoinByInvite.html)
 *     and [join
 *     requests](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantJoinByRequest.html).
 * @param bool $leave [Leave
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantLeave.html)
 * @param bool $invite [Invite
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantInvite.html)
 * @param bool $ban [Ban
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleBan.html)
 * @param bool $unban [Unban
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleBan.html)
 * @param bool $kick [Kick
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleBan.html)
 * @param bool $unkick [Unkick
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleBan.html)
 * @param bool $promote [Admin promotion
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleAdmin.html)
 * @param bool $demote [Admin demotion
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleAdmin.html)
 * @param bool $info Info change events (when
 *     [about](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeAbout.html),
 *     [linked
 *     chat](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeLinkedChat.html),
 *     [location](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeLocation.html),
 *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangePhoto.html),
 *     [stickerset](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeStickerSet.html),
 *     [title](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeTitle.html)
 *     or
 *     [username](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeUsername.html),
 *     [slowmode](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleSlowMode.html),
 *     [history
 *     TTL](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionChangeHistoryTTL.html)
 *     settings of a channel gets modified)
 * @param bool $settings Settings change events
 *     ([invites](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleInvites.html),
 *     [hidden
 *     prehistory](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionTogglePreHistoryHidden.html),
 *     [signatures](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleSignatures.html),
 *     [default banned
 *     rights](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionDefaultBannedRights.html),
 *     [forum toggle
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionToggleForum.html))
 * @param bool $pinned [Message pin
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionUpdatePinned.html)
 * @param bool $edit [Message edit
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionEditMessage.html)
 * @param bool $delete [Message deletion
 *     events](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionDeleteMessage.html)
 * @param bool $group_call Group call events
 * @param bool $invites Invite events
 * @param bool $send A message was posted in a channel
 * @param bool $forums [Forum](https://core.telegram.org/api/forum)-related events
 * @param bool $sub_extend [Telegram Star subscription extension events
 *     »](https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantSubExtend.html)
 * @param bool $edit_rank
 */
final readonly class ChannelAdminLogEventsFilter implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventsFilter
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventsFilter';
    public const FLAG_TRUE = ['join', 'leave', 'invite', 'ban', 'unban', 'kick', 'unkick', 'promote', 'demote', 'info', 'settings', 'pinned', 'edit', 'delete', 'group_call', 'invites', 'send', 'forums', 'sub_extend', 'edit_rank'];

    public function __construct(
        public bool $join = false,
        public bool $leave = false,
        public bool $invite = false,
        public bool $ban = false,
        public bool $unban = false,
        public bool $kick = false,
        public bool $unkick = false,
        public bool $promote = false,
        public bool $demote = false,
        public bool $info = false,
        public bool $settings = false,
        public bool $pinned = false,
        public bool $edit = false,
        public bool $delete = false,
        public bool $group_call = false,
        public bool $invites = false,
        public bool $send = false,
        public bool $forums = false,
        public bool $sub_extend = false,
        public bool $edit_rank = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            join: (bool) ($data['join'] ?? false),
            leave: (bool) ($data['leave'] ?? false),
            invite: (bool) ($data['invite'] ?? false),
            ban: (bool) ($data['ban'] ?? false),
            unban: (bool) ($data['unban'] ?? false),
            kick: (bool) ($data['kick'] ?? false),
            unkick: (bool) ($data['unkick'] ?? false),
            promote: (bool) ($data['promote'] ?? false),
            demote: (bool) ($data['demote'] ?? false),
            info: (bool) ($data['info'] ?? false),
            settings: (bool) ($data['settings'] ?? false),
            pinned: (bool) ($data['pinned'] ?? false),
            edit: (bool) ($data['edit'] ?? false),
            delete: (bool) ($data['delete'] ?? false),
            group_call: (bool) ($data['group_call'] ?? false),
            invites: (bool) ($data['invites'] ?? false),
            send: (bool) ($data['send'] ?? false),
            forums: (bool) ($data['forums'] ?? false),
            sub_extend: (bool) ($data['sub_extend'] ?? false),
            edit_rank: (bool) ($data['edit_rank'] ?? false),
        );
    }
}
