<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionPollAppendAnswer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPollAppendAnswer.html
 *
 * @param Type\PollAnswer $answer
 */
final readonly class MessageActionPollAppendAnswer implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPollAppendAnswer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer $answer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            answer: Hydrator::object($data['answer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer::class),
        );
    }
}
