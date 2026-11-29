<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An item of a todo list ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/todoItem.html
 *
 * @param int $id ID of the item, a positive (non-zero) integer unique within the current list.
 * @param Type\TextWithEntities $title Text of the item, maximum length equal to
 *     [todo_item_length_max
 *     »](https://core.telegram.org/api/config#todo-item-length-max).
 */
final readonly class TodoItem implements \Bazzastyle\BazzaUserBot\Tl\Type\TodoItem
{
    use ConstructorTrait;

    public const TL = 'todoItem';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
