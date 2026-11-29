<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Items were marked as completed or not completed in a todo list ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionTodoCompletions.html
 *
 * @param list<int> $completed Items marked as completed.
 * @param list<int> $incompleted Items marked as not completed.
 */
final readonly class MessageActionTodoCompletions implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionTodoCompletions';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $completed,
        public array $incompleted,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            completed: (array) Hydrator::deep($data['completed'] ?? []),
            incompleted: (array) Hydrator::deep($data['incompleted'] ?? []),
        );
    }
}
