<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How a peer voted in a multiple-choice poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messagePeerVoteMultiple.html
 *
 * @param Type\Peer $peer Peer ID
 * @param list<string> $options Options chosen by the peer
 * @param int $date When did the peer cast their votes
 */
final readonly class MessagePeerVoteMultiple implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerVote
{
    use ConstructorTrait;

    public const TL = 'messagePeerVoteMultiple';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $options,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            options: (array) Hydrator::deep($data['options'] ?? []),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
