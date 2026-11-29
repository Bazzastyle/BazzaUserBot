<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The results of a poll have changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessagePoll.html
 *
 * @param int $poll_id Poll ID
 * @param Type\PollResults $results New poll results
 * @param Type\Peer|null $peer
 * @param int|null $msg_id
 * @param int|null $top_msg_id
 * @param Type\Poll|null $poll If the server knows the client hasn't cached this poll yet, the poll
 *     itself
 */
final readonly class UpdateMessagePoll implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessagePoll';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $poll_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PollResults $results,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?int $msg_id = null,
        public ?int $top_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Poll $poll = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            poll_id: (int) ($data['poll_id'] ?? 0),
            results: Hydrator::object($data['results'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PollResults::class),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            msg_id: isset($data['msg_id']) ? (int) $data['msg_id'] : null,
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            poll: isset($data['poll']) ? Hydrator::object($data['poll'], \Bazzastyle\BazzaUserBot\Tl\Type\Poll::class) : null,
        );
    }
}
