<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new member was accepted to the chat by an admin
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantJoinByRequest.html
 *
 * @param Type\ExportedChatInvite $invite The invite link that was used to join the chat
 * @param int $approved_by ID of the admin that approved the invite
 */
final readonly class ChannelAdminLogEventActionParticipantJoinByRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantJoinByRequest';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite,
        public int $approved_by,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            approved_by: (int) ($data['approved_by'] ?? 0),
        );
    }
}
