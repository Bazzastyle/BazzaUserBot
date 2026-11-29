<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user joined the supergroup/channel using a specific invite link
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantJoinByInvite.html
 *
 * @param Type\ExportedChatInvite $invite The invite link used to join the
 *     [supergroup/channel](https://core.telegram.org/api/channel)
 * @param bool $via_chatlist The participant joined by importing a [chat folder deep link
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 */
final readonly class ChannelAdminLogEventActionParticipantJoinByInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantJoinByInvite';
    public const FLAG_TRUE = ['via_chatlist'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite,
        public bool $via_chatlist = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            via_chatlist: (bool) ($data['via_chatlist'] ?? false),
        );
    }
}
