<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Encrypted service message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedMessageService.html
 *
 * @param int $random_id
 * @param int $chat_id ID of encrypted chat
 * @param int $date Date of sending
 * @param string $bytes
 */
final readonly class EncryptedMessageService implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedMessage
{
    use ConstructorTrait;

    public const TL = 'encryptedMessageService';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $random_id,
        public int $chat_id,
        public int $date,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random_id: (int) ($data['random_id'] ?? 0),
            chat_id: (int) ($data['chat_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
