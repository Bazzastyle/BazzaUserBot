<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Items were appended to the todo list ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionTodoAppendTasks.html
 *
 * @param list<Type\TodoItem> $list Appended items.
 */
final readonly class MessageActionTodoAppendTasks implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionTodoAppendTasks';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $list,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            list: Hydrator::list($data['list'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TodoItem::class),
        );
    }
}
