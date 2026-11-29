<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A completed todo list » item.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/todoCompletion.html
 *
 * @param int $id The ID of the completed item.
 * @param Type\Peer $completed_by
 * @param int $date When was the item completed.
 */
final readonly class TodoCompletion implements \Bazzastyle\BazzaUserBot\Tl\Type\TodoCompletion
{
    use ConstructorTrait;

    public const TL = 'todoCompletion';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $completed_by,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            completed_by: Hydrator::object($data['completed_by'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
