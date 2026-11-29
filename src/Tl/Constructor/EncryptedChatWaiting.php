<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat waiting for approval of second participant.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedChatWaiting.html
 *
 * @param int $id Chat ID
 * @param int $access_hash Checking sum depending on user ID
 * @param int $date Date of chat creation
 * @param int $admin_id Chat creator ID
 * @param int $participant_id ID of second chat participant
 */
final readonly class EncryptedChatWaiting implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
{
    use ConstructorTrait;

    public const TL = 'encryptedChatWaiting';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            admin_id: (int) ($data['admin_id'] ?? 0),
            participant_id: (int) ($data['participant_id'] ?? 0),
        );
    }
}
