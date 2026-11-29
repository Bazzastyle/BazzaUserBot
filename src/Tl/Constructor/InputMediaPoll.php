<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A poll
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaPoll.html
 *
 * @param Type\Poll $poll The poll to send
 * @param list<int>|null $correct_answers Correct answer IDs (for quiz polls)
 * @param Type\InputMedia|null $attached_media
 * @param string|null $solution Explanation of quiz solution
 * @param list<Type\MessageEntity>|null $solution_entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param Type\InputMedia|null $solution_media
 */
final readonly class InputMediaPoll implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaPoll';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Poll $poll,
        public ?array $correct_answers = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $attached_media = null,
        public ?string $solution = null,
        public ?array $solution_entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $solution_media = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            poll: Hydrator::object($data['poll'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Poll::class),
            correct_answers: isset($data['correct_answers']) ? Hydrator::deep($data['correct_answers']) : null,
            attached_media: isset($data['attached_media']) ? Hydrator::object($data['attached_media'], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class) : null,
            solution: isset($data['solution']) ? (string) $data['solution'] : null,
            solution_entities: isset($data['solution_entities']) ? Hydrator::list($data['solution_entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            solution_media: isset($data['solution_media']) ? Hydrator::object($data['solution_media'], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class) : null,
        );
    }
}
