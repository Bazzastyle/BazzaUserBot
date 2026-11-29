<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new participant info could be found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.channelParticipantsNotModified.html
 */
final readonly class ChannelParticipantsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipants
{
    use ConstructorTrait;

    public const TL = 'channels.channelParticipantsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
