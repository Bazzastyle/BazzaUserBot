<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/poll.html
 *
 * @param int $id ID of the poll
 * @param Type\TextWithEntities $question The question of the poll (only
 *     [Premium](https://core.telegram.org/api/premium) users can
 *     use [custom emoji
 *     entities](https://core.telegram.org/api/custom-emoji)
 *     here).
 * @param list<Type\PollAnswer> $answers The possible answers
 *     (2-[poll_answers_max](https://core.telegram.org/api/config#poll-answers-max)),
 *     vote using
 *     [messages.sendVote](https://docs.madelineproto.xyz/API_docs/methods/messages.sendVote.html).
 * @param int $hash
 * @param bool $closed Whether the poll is closed and doesn't accept any more answers
 * @param bool $public_voters Whether cast votes are publicly visible to all users (non-anonymous
 *     poll)
 * @param bool $multiple_choice Whether multiple options can be chosen as answer
 * @param bool $quiz Whether this is a quiz (with wrong and correct answers, results shown in the
 *     return type)
 * @param bool $open_answers
 * @param bool $revoting_disabled
 * @param bool $shuffle_answers
 * @param bool $hide_results_until_close
 * @param bool $creator
 * @param bool $subscribers_only
 * @param int|null $close_period Amount of time in seconds the poll will be active after creation,
 *     5-600. Can't be used together with close_date.
 * @param int|null $close_date Point in time (Unix timestamp) when the poll will be automatically
 *     closed. Must be at least 5 and no more than 600 seconds in the
 *     future; can't be used together with close_period.
 * @param list<string>|null $countries_iso2
 */
final readonly class Poll implements \Bazzastyle\BazzaUserBot\Tl\Type\Poll
{
    use ConstructorTrait;

    public const TL = 'poll';
    public const FLAG_TRUE = ['closed', 'public_voters', 'multiple_choice', 'quiz', 'open_answers', 'revoting_disabled', 'shuffle_answers', 'hide_results_until_close', 'creator', 'subscribers_only'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $question,
        public array $answers,
        public int $hash,
        public bool $closed = false,
        public bool $public_voters = false,
        public bool $multiple_choice = false,
        public bool $quiz = false,
        public bool $open_answers = false,
        public bool $revoting_disabled = false,
        public bool $shuffle_answers = false,
        public bool $hide_results_until_close = false,
        public bool $creator = false,
        public bool $subscribers_only = false,
        public ?int $close_period = null,
        public ?int $close_date = null,
        public ?array $countries_iso2 = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            question: Hydrator::object($data['question'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            answers: Hydrator::list($data['answers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer::class),
            hash: (int) ($data['hash'] ?? 0),
            closed: (bool) ($data['closed'] ?? false),
            public_voters: (bool) ($data['public_voters'] ?? false),
            multiple_choice: (bool) ($data['multiple_choice'] ?? false),
            quiz: (bool) ($data['quiz'] ?? false),
            open_answers: (bool) ($data['open_answers'] ?? false),
            revoting_disabled: (bool) ($data['revoting_disabled'] ?? false),
            shuffle_answers: (bool) ($data['shuffle_answers'] ?? false),
            hide_results_until_close: (bool) ($data['hide_results_until_close'] ?? false),
            creator: (bool) ($data['creator'] ?? false),
            subscribers_only: (bool) ($data['subscribers_only'] ?? false),
            close_period: isset($data['close_period']) ? (int) $data['close_period'] : null,
            close_date: isset($data['close_date']) ? (int) $data['close_date'] : null,
            countries_iso2: isset($data['countries_iso2']) ? Hydrator::deep($data['countries_iso2']) : null,
        );
    }
}
