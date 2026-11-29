<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Request to create an encrypted chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedChatRequested.html
 *
 * @param int $id Chat ID
 * @param int $access_hash Check sum depending on user ID
 * @param int $date Chat creation date
 * @param int $admin_id Chat creator ID
 * @param int $participant_id ID of second chat participant
 * @param string $g_a `A = g ^ a mod p`, see
 *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 */
final readonly class EncryptedChatRequested implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
{
    use ConstructorTrait;

    public const TL = 'encryptedChatRequested';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public string $g_a,
        public ?int $folder_id = null,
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
            g_a: (string) ($data['g_a'] ?? ''),
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
        );
    }
}
