<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Results of poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pollResults.html
 *
 * @param bool $min Similar to [min](https://core.telegram.org/api/min) objects, used for poll
 *     constructors that are the same for all users so they don't have the option
 *     chosen by the current user (you can use
 *     [messages.getPollResults](https://docs.madelineproto.xyz/API_docs/methods/messages.getPollResults.html)
 *     to get the full poll results).
 * @param bool $has_unread_votes
 * @param bool $can_view_stats
 * @param list<Type\PollAnswerVoters>|null $results Poll results
 * @param int|null $total_voters Total number of people that voted in the poll
 * @param list<Type\Peer>|null $recent_voters IDs of the last users that recently voted in the poll
 * @param string|null $solution Explanation of quiz solution
 * @param list<Type\MessageEntity>|null $solution_entities [Message entities for styled text in quiz
 *     solution](https://core.telegram.org/api/entities)
 * @param Type\MessageMedia|null $solution_media
 */
final readonly class PollResults implements \Bazzastyle\BazzaUserBot\Tl\Type\PollResults
{
    use ConstructorTrait;

    public const TL = 'pollResults';
    public const FLAG_TRUE = ['min', 'has_unread_votes', 'can_view_stats'];

    public function __construct(
        public bool $min = false,
        public bool $has_unread_votes = false,
        public bool $can_view_stats = false,
        public ?array $results = null,
        public ?int $total_voters = null,
        public ?array $recent_voters = null,
        public ?string $solution = null,
        public ?array $solution_entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $solution_media = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            min: (bool) ($data['min'] ?? false),
            has_unread_votes: (bool) ($data['has_unread_votes'] ?? false),
            can_view_stats: (bool) ($data['can_view_stats'] ?? false),
            results: isset($data['results']) ? Hydrator::list($data['results'], \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswerVoters::class) : null,
            total_voters: isset($data['total_voters']) ? (int) $data['total_voters'] : null,
            recent_voters: isset($data['recent_voters']) ? Hydrator::list($data['recent_voters'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            solution: isset($data['solution']) ? (string) $data['solution'] : null,
            solution_entities: isset($data['solution_entities']) ? Hydrator::list($data['solution_entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            solution_media: isset($data['solution_media']) ? Hydrator::object($data['solution_media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
        );
    }
}
