<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a deleted forum topic.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/forumTopicDeleted.html
 *
 * @param int $id The ID of the deleted forum topic.
 */
final readonly class ForumTopicDeleted implements \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic
{
    use ConstructorTrait;

    public const TL = 'forumTopicDeleted';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
