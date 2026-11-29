<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user left the channel/supergroup (in the case of big groups, info of the user that has joined
 *     isn't shown)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantLeave.html
 */
final readonly class ChannelAdminLogEventActionParticipantLeave implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantLeave';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
