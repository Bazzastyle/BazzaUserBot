<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A participant that left the channel/supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantLeft.html
 *
 * @param Type\Peer $peer The peer that left
 */
final readonly class ChannelParticipantLeft implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipantLeft';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
        );
    }
}
