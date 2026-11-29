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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaPoll.html
 *
 * @param Type\Poll $poll The poll
 * @param Type\PollResults $results The results of the poll
 * @param Type\MessageMedia|null $attached_media
 */
final readonly class MessageMediaPoll implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaPoll';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Poll $poll,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PollResults $results,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $attached_media = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            poll: Hydrator::object($data['poll'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Poll::class),
            results: Hydrator::object($data['results'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PollResults::class),
            attached_media: isset($data['attached_media']) ? Hydrator::object($data['attached_media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
        );
    }
}
