<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The admin rights of a user were changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantToggleAdmin.html
 *
 * @param Type\ChannelParticipant $prev_participant Previous admin rights
 * @param Type\ChannelParticipant $new_participant New admin rights
 */
final readonly class ChannelAdminLogEventActionParticipantToggleAdmin implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantToggleAdmin';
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
