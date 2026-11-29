<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates the channel was migrated from the specified chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChannelMigrateFrom.html
 *
 * @param string $title The old chat title
 * @param int $chat_id The old chat ID
 */
final readonly class MessageActionChannelMigrateFrom implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChannelMigrateFrom';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public int $chat_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            chat_id: (int) ($data['chat_id'] ?? 0),
        );
    }
}
