<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Fetch only admin participants
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantsAdmins.html
 */
final readonly class ChannelParticipantsAdmins implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipantsFilter
{
    use ConstructorTrait;

    public const TL = 'channelParticipantsAdmins';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
