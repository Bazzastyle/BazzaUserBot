<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * channelAdminLogEvent.user_id has set the volume of participant.peer to participant.volume
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantVolume.html
 *
 * @param Type\GroupCallParticipant $participant The participant whose volume was changed
 */
final readonly class ChannelAdminLogEventActionParticipantVolume implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantVolume';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant $participant,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            participant: Hydrator::object($data['participant'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant::class),
        );
    }
}
