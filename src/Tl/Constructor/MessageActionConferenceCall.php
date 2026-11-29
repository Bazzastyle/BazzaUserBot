<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a conference call (or an invitation to a conference call, if neither the missed nor
 *     active flags are set).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionConferenceCall.html
 *
 * @param int $call_id Call ID.
 * @param bool $missed Whether the conference call has ended and the user hasn't joined.
 * @param bool $active Whether the user is currently in the conference call.
 * @param bool $video Whether this is a video conference call.
 * @param int|null $duration Call duration, for left calls only.
 * @param list<Type\Peer>|null $other_participants Identifiers of some other call participants.
 */
final readonly class MessageActionConferenceCall implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionConferenceCall';
    public const FLAG_TRUE = ['missed', 'active', 'video'];

    public function __construct(
        public int $call_id,
        public bool $missed = false,
        public bool $active = false,
        public bool $video = false,
        public ?int $duration = null,
        public ?array $other_participants = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call_id: (int) ($data['call_id'] ?? 0),
            missed: (bool) ($data['missed'] ?? false),
            active: (bool) ($data['active'] ?? false),
            video: (bool) ($data['video'] ?? false),
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
            other_participants: isset($data['other_participants']) ? Hydrator::list($data['other_participants'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
