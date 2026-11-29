<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new messages matching the query were found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.messagesNotModified.html
 *
 * @param int $count Number of results found server-side by the given query
 */
final readonly class MessagesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
{
    use ConstructorTrait;

    public const TL = 'messages.messagesNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
        );
    }
}
