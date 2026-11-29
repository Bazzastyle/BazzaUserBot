<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message reactions »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReactions.html
 *
 * @param list<Type\ReactionCount> $results Reactions
 * @param bool $min Similar to [min](https://core.telegram.org/api/min) objects, used for [message
 *     reaction »](https://core.telegram.org/api/reactions) constructors that are the
 *     same for all users so they don't have the reactions sent by the current user
 *     (you can use
 *     [messages.getMessagesReactions](https://docs.madelineproto.xyz/API_docs/methods/messages.getMessagesReactions.html)
 *     to get the full reaction info).
 * @param bool $can_see_list Whether
 *     [messages.getMessageReactionsList](https://docs.madelineproto.xyz/API_docs/methods/messages.getMessageReactionsList.html)
 *     can be used to see how each specific peer reacted to the message
 * @param bool $reactions_as_tags If set or if there are no reactions, all present and future
 *     reactions should be treated as [message tags, see here » for more
 *     info](https://core.telegram.org/api/saved-messages#tags).
 * @param list<Type\MessagePeerReaction>|null $recent_reactions List of recent peers and their
 *     reactions
 * @param list<Type\MessageReactor>|null $top_reactors [Paid Telegram Star reactions leaderboard
 *     »](https://core.telegram.org/api/reactions#paid-reactions)
 *     for this message.
 */
final readonly class MessageReactions implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions
{
    use ConstructorTrait;

    public const TL = 'messageReactions';
    public const FLAG_TRUE = ['min', 'can_see_list', 'reactions_as_tags'];

    public function __construct(
        public array $results,
        public bool $min = false,
        public bool $can_see_list = false,
        public bool $reactions_as_tags = false,
        public ?array $recent_reactions = null,
        public ?array $top_reactors = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            results: Hydrator::list($data['results'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionCount::class),
            min: (bool) ($data['min'] ?? false),
            can_see_list: (bool) ($data['can_see_list'] ?? false),
            reactions_as_tags: (bool) ($data['reactions_as_tags'] ?? false),
            recent_reactions: isset($data['recent_reactions']) ? Hydrator::list($data['recent_reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerReaction::class) : null,
            top_reactors: isset($data['top_reactors']) ? Hydrator::list($data['top_reactors'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactor::class) : null,
        );
    }
}
