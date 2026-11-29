<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Creates a todo list ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaTodo.html
 *
 * @param Type\TodoList $todo The todo list.
 */
final readonly class InputMediaTodo implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaTodo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TodoList $todo,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            todo: Hydrator::object($data['todo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TodoList::class),
        );
    }
}
