<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A poll answer, and how users voted on it
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pollAnswerVoters.html
 *
 * @param string $option The param that has to be passed to
 *     [messages.sendVote](https://docs.madelineproto.xyz/API_docs/methods/messages.sendVote.html).
 * @param bool $chosen Whether we have chosen this answer
 * @param bool $correct For quizzes, whether the option we have chosen is correct
 * @param int|null $voters How many users voted for this option
 * @param list<Type\Peer>|null $recent_voters
 */
final readonly class PollAnswerVoters implements \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswerVoters
{
    use ConstructorTrait;

    public const TL = 'pollAnswerVoters';
    public const FLAG_TRUE = ['chosen', 'correct'];

    public function __construct(
        public string $option,
        public bool $chosen = false,
        public bool $correct = false,
        public ?int $voters = null,
        public ?array $recent_voters = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            option: (string) ($data['option'] ?? ''),
            chosen: (bool) ($data['chosen'] ?? false),
            correct: (bool) ($data['correct'] ?? false),
            voters: isset($data['voters']) ? (int) $data['voters'] : null,
            recent_voters: isset($data['recent_voters']) ? Hydrator::list($data['recent_voters'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
