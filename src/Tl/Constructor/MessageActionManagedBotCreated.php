<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionManagedBotCreated attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionManagedBotCreated.html
 *
 * @param int $bot_id
 */
final readonly class MessageActionManagedBotCreated implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionManagedBotCreated';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
        );
    }
}
