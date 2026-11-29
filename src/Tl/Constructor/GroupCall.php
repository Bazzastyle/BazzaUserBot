<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a group call or livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCall.html
 *
 * @param int $id Group call ID
 * @param int $access_hash Group call access hash
 * @param int $participants_count Participant count
 * @param int $unmuted_video_limit Maximum number of people allowed to stream video into the call
 * @param int $version Version
 * @param bool $join_muted Whether the user should be muted upon joining the call
 * @param bool $can_change_join_muted Whether the current user can change the value of the
 *     `join_muted` flag using
 *     [phone.toggleGroupCallSettings](https://docs.madelineproto.xyz/API_docs/methods/phone.toggleGroupCallSettings.html)
 * @param bool $join_date_asc Specifies the ordering to use when locally sorting by date and
 *     displaying in the UI group call participants.
 * @param bool $schedule_start_subscribed Whether we subscribed to the scheduled call
 * @param bool $can_start_video Whether you can start streaming video into the call
 * @param bool $record_video_active Whether the group call is currently being recorded
 * @param bool $rtmp_stream Whether RTMP streams are allowed
 * @param bool $listeners_hidden Whether the listeners list is hidden and cannot be fetched using
 *     [phone.getGroupParticipants](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupParticipants.html).
 *     The `phone.groupParticipants.count` and
 *     `groupCall.participants_count` counters will still include
 *     listeners.
 * @param bool $conference Whether this is an E2E conference call.
 * @param bool $creator Whether we're created this group call.
 * @param bool $messages_enabled
 * @param bool $can_change_messages_enabled
 * @param bool $min
 * @param string|null $title Group call title
 * @param int|null $stream_dc_id DC ID to be used for livestream chunks
 * @param int|null $record_start_date When was the recording started
 * @param int|null $schedule_date When is the call scheduled to start
 * @param int|null $unmuted_video_count Number of people currently streaming video into the call
 * @param string|null $invite_link Invitation link for the conference.
 * @param int|null $send_paid_messages_stars
 * @param Type\Peer|null $default_send_as
 */
final readonly class GroupCall implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall
{
    use ConstructorTrait;

    public const TL = 'groupCall';
    public const FLAG_TRUE = ['join_muted', 'can_change_join_muted', 'join_date_asc', 'schedule_start_subscribed', 'can_start_video', 'record_video_active', 'rtmp_stream', 'listeners_hidden', 'conference', 'creator', 'messages_enabled', 'can_change_messages_enabled', 'min'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $participants_count,
        public int $unmuted_video_limit,
        public int $version,
        public bool $join_muted = false,
        public bool $can_change_join_muted = false,
        public bool $join_date_asc = false,
        public bool $schedule_start_subscribed = false,
        public bool $can_start_video = false,
        public bool $record_video_active = false,
        public bool $rtmp_stream = false,
        public bool $listeners_hidden = false,
        public bool $conference = false,
        public bool $creator = false,
        public bool $messages_enabled = false,
        public bool $can_change_messages_enabled = false,
        public bool $min = false,
        public ?string $title = null,
        public ?int $stream_dc_id = null,
        public ?int $record_start_date = null,
        public ?int $schedule_date = null,
        public ?int $unmuted_video_count = null,
        public ?string $invite_link = null,
        public ?int $send_paid_messages_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $default_send_as = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            participants_count: (int) ($data['participants_count'] ?? 0),
            unmuted_video_limit: (int) ($data['unmuted_video_limit'] ?? 0),
            version: (int) ($data['version'] ?? 0),
            join_muted: (bool) ($data['join_muted'] ?? false),
            can_change_join_muted: (bool) ($data['can_change_join_muted'] ?? false),
            join_date_asc: (bool) ($data['join_date_asc'] ?? false),
            schedule_start_subscribed: (bool) ($data['schedule_start_subscribed'] ?? false),
            can_start_video: (bool) ($data['can_start_video'] ?? false),
            record_video_active: (bool) ($data['record_video_active'] ?? false),
            rtmp_stream: (bool) ($data['rtmp_stream'] ?? false),
            listeners_hidden: (bool) ($data['listeners_hidden'] ?? false),
            conference: (bool) ($data['conference'] ?? false),
            creator: (bool) ($data['creator'] ?? false),
            messages_enabled: (bool) ($data['messages_enabled'] ?? false),
            can_change_messages_enabled: (bool) ($data['can_change_messages_enabled'] ?? false),
            min: (bool) ($data['min'] ?? false),
            title: isset($data['title']) ? (string) $data['title'] : null,
            stream_dc_id: isset($data['stream_dc_id']) ? (int) $data['stream_dc_id'] : null,
            record_start_date: isset($data['record_start_date']) ? (int) $data['record_start_date'] : null,
            schedule_date: isset($data['schedule_date']) ? (int) $data['schedule_date'] : null,
            unmuted_video_count: isset($data['unmuted_video_count']) ? (int) $data['unmuted_video_count'] : null,
            invite_link: isset($data['invite_link']) ? (string) $data['invite_link'] : null,
            send_paid_messages_stars: isset($data['send_paid_messages_stars']) ? (int) $data['send_paid_messages_stars'] : null,
            default_send_as: isset($data['default_send_as']) ? Hydrator::object($data['default_send_as'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
