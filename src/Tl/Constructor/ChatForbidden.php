<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A group to which the user has no access. E.g., because the user was kicked from the group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatForbidden.html
 *
 * @param int $id User identifier
 * @param string $title Group name
 */
final readonly class ChatForbidden implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'chatForbidden';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public string $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
        );
    }
}
