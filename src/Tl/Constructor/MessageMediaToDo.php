<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a todo list ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaToDo.html
 *
 * @param Type\TodoList $todo The todo list.
 * @param list<Type\TodoCompletion>|null $completions Completed items.
 */
final readonly class MessageMediaToDo implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaToDo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TodoList $todo,
        public ?array $completions = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            todo: Hydrator::object($data['todo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TodoList::class),
            completions: isset($data['completions']) ? Hydrator::list($data['completions'], \Bazzastyle\BazzaUserBot\Tl\Type\TodoCompletion::class) : null,
        );
    }
}
