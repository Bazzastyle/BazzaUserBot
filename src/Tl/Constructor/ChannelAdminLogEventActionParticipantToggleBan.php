<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The banned rights of a user were changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleBan.html
 *
 * @param Type\ChannelParticipant $prev_participant Old banned rights of user
 * @param Type\ChannelParticipant $new_participant New banned rights of user
 */
final readonly class ChannelAdminLogEventActionParticipantToggleBan implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantToggleBan';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant $prev_participant,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant $new_participant,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_participant: Hydrator::object($data['prev_participant'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class),
            new_participant: Hydrator::object($data['new_participant'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant::class),
        );
    }
}
