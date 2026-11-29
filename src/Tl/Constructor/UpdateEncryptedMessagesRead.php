<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Communication history in an encrypted chat was marked as read.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEncryptedMessagesRead.html
 *
 * @param int $chat_id Chat ID
 * @param int $max_date Maximum value of data for read messages
 * @param int $date Time when messages were read
 */
final readonly class UpdateEncryptedMessagesRead implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEncryptedMessagesRead';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $max_date,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            max_date: (int) ($data['max_date'] ?? 0),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
