<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How users voted in a poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.votesList.html
 *
 * @param int $count Total number of votes for all options (or only for the chosen `option`, if
 *     provided to
 *     [messages.getPollVotes](https://docs.madelineproto.xyz/API_docs/methods/messages.getPollVotes.html))
 * @param list<Type\MessagePeerVote> $votes Vote info for each user
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Info about users that voted in the poll
 * @param string|null $next_offset Offset to use with the next
 *     [messages.getPollVotes](https://docs.madelineproto.xyz/API_docs/methods/messages.getPollVotes.html)
 *     request, empty string if no more results are available.
 */
final readonly class VotesList implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\VotesList
{
    use ConstructorTrait;

    public const TL = 'messages.votesList';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $votes,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            votes: Hydrator::list($data['votes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerVote::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
