<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a group call participant
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallParticipant.html
 *
 * @param Type\Peer $peer Peer information
 * @param int $date When did this participant join the group call
 * @param int $source Source ID
 * @param bool $muted Whether the participant is muted
 * @param bool $left Whether the participant has left
 * @param bool $can_self_unmute Whether the participant can unmute themselves
 * @param bool $just_joined Whether the participant has just joined
 * @param bool $versioned If set, and
 *     [updateGroupCallParticipants](https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallParticipants.html).version
 *     &lt; locally stored call.version, info about this participant should be
 *     ignored. If (...), and
 *     [updateGroupCallParticipants](https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallParticipants.html).version
 *     &gt; call.version+1, the participant list should be refetched using
 *     [phone.getGroupParticipants](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupParticipants.html).
 * @param bool $min If not set, the `volume` and `muted_by_you` fields can be safely used to
 *     overwrite locally cached information; otherwise, `volume` will contain valid
 *     information only if `volume_by_admin` is set both in the cache and in the
 *     received constructor.
 * @param bool $muted_by_you Whether this participant was muted by the current user
 * @param bool $volume_by_admin Whether our volume can only changed by an admin
 * @param bool $self Whether this participant is the current user
 * @param bool $video_joined Whether this participant is currently broadcasting video
 * @param int|null $active_date When was this participant last active in the group call
 * @param int|null $volume Volume, if not set the volume is set to 100%.
 * @param string|null $about Info about this participant
 * @param int|null $raise_hand_rating Specifies the UI visualization order of peers with raised
 *     hands: peers with a higher rating should be showed first in
 *     the list.
 * @param Type\GroupCallParticipantVideo|null $video Info about the video stream the participant is
 *     currently broadcasting
 * @param Type\GroupCallParticipantVideo|null $presentation Info about the screen sharing stream the
 *     participant is currently broadcasting
 * @param int|null $paid_stars_total
 */
final readonly class GroupCallParticipant implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant
{
    use ConstructorTrait;

    public const TL = 'groupCallParticipant';
    public const FLAG_TRUE = ['muted', 'left', 'can_self_unmute', 'just_joined', 'versioned', 'min', 'muted_by_you', 'volume_by_admin', 'self', 'video_joined'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $date,
        public int $source,
        public bool $muted = false,
        public bool $left = false,
        public bool $can_self_unmute = false,
        public bool $just_joined = false,
        public bool $versioned = false,
        public bool $min = false,
        public bool $muted_by_you = false,
        public bool $volume_by_admin = false,
        public bool $self = false,
        public bool $video_joined = false,
        public ?int $active_date = null,
        public ?int $volume = null,
        public ?string $about = null,
        public ?int $raise_hand_rating = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideo $video = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideo $presentation = null,
        public ?int $paid_stars_total = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            source: (int) ($data['source'] ?? 0),
            muted: (bool) ($data['muted'] ?? false),
            left: (bool) ($data['left'] ?? false),
            can_self_unmute: (bool) ($data['can_self_unmute'] ?? false),
            just_joined: (bool) ($data['just_joined'] ?? false),
            versioned: (bool) ($data['versioned'] ?? false),
            min: (bool) ($data['min'] ?? false),
            muted_by_you: (bool) ($data['muted_by_you'] ?? false),
            volume_by_admin: (bool) ($data['volume_by_admin'] ?? false),
            self: (bool) ($data['self'] ?? false),
            video_joined: (bool) ($data['video_joined'] ?? false),
            active_date: isset($data['active_date']) ? (int) $data['active_date'] : null,
            volume: isset($data['volume']) ? (int) $data['volume'] : null,
            about: isset($data['about']) ? (string) $data['about'] : null,
            raise_hand_rating: isset($data['raise_hand_rating']) ? (int) $data['raise_hand_rating'] : null,
            video: isset($data['video']) ? Hydrator::object($data['video'], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideo::class) : null,
            presentation: isset($data['presentation']) ? Hydrator::object($data['presentation'], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideo::class) : null,
            paid_stars_total: isset($data['paid_stars_total']) ? (int) $data['paid_stars_total'] : null,
        );
    }
}
