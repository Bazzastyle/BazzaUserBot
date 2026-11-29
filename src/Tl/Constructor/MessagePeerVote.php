<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How a peer voted in a poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messagePeerVote.html
 *
 * @param Type\Peer $peer Peer ID
 * @param string $option The option chosen by the peer
 * @param int $date When did the peer cast the vote
 */
final readonly class MessagePeerVote implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerVote
{
    use ConstructorTrait;

    public const TL = 'messagePeerVote';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public string $option,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            option: (string) ($data['option'] ?? ''),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
