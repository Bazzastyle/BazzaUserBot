<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How a peer voted in a poll (reduced constructor, returned if an option was provided to
 *     messages.getPollVotes)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messagePeerVoteInputOption.html
 *
 * @param Type\Peer $peer The peer that voted for the queried `option`
 * @param int $date When did the peer cast the vote
 */
final readonly class MessagePeerVoteInputOption implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerVote
{
    use ConstructorTrait;

    public const TL = 'messagePeerVoteInputOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
