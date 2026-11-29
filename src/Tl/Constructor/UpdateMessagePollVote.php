<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A specific peer has voted in a poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessagePollVote.html
 *
 * @param int $poll_id Poll ID
 * @param Type\Peer $peer The peer that voted in the poll
 * @param list<string> $options Chosen option(s)
 * @param list<int> $positions
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateMessagePollVote implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessagePollVote';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $poll_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $options,
        public array $positions,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            poll_id: (int) ($data['poll_id'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            options: (array) Hydrator::deep($data['options'] ?? []),
            positions: (array) Hydrator::deep($data['positions'] ?? []),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
