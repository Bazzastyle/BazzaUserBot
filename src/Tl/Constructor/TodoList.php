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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/todoList.html
 *
 * @param Type\TextWithEntities $title Title of the todo list, maximum length equal to
 *     [todo_title_length_max
 *     »](https://core.telegram.org/api/config#todo-title-length-max).
 * @param list<Type\TodoItem> $list Items of the list.
 * @param bool $others_can_append If set, users different from the creator of the list can append
 *     items to the list.
 * @param bool $others_can_complete If set, users different from the creator of the list can
 *     complete items in the list.
 */
final readonly class TodoList implements \Bazzastyle\BazzaUserBot\Tl\Type\TodoList
{
    use ConstructorTrait;

    public const TL = 'todoList';
    public const FLAG_TRUE = ['others_can_append', 'others_can_complete'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
        public array $list,
        public bool $others_can_append = false,
        public bool $others_can_complete = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            list: Hydrator::list($data['list'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TodoItem::class),
            others_can_append: (bool) ($data['others_can_append'] ?? false),
            others_can_complete: (bool) ($data['others_can_complete'] ?? false),
        );
    }
}
