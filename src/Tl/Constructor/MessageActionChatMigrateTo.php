<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates the chat was migrated to the specified supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatMigrateTo.html
 *
 * @param int $channel_id The supergroup it was migrated to
 */
final readonly class MessageActionChatMigrateTo implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatMigrateTo';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
        );
    }
}
