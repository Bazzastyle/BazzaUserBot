<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Encrypted chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedChat.html
 *
 * @param int $id Chat ID
 * @param int $access_hash Check sum dependent on the user ID
 * @param int $date Date chat was created
 * @param int $admin_id Chat creator ID
 * @param int $participant_id ID of the second chat participant
 * @param string $g_a_or_b `B = g ^ b mod p`, if the currently authorized user is the chat's
 *     creator, or `A = g ^ a mod p` otherwise See
 *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
 *     for more info
 * @param int $key_fingerprint 64-bit fingerprint of received key
 */
final readonly class EncryptedChat implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
{
    use ConstructorTrait;

    public const TL = 'encryptedChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public string $g_a_or_b,
        public int $key_fingerprint,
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
            g_a_or_b: (string) ($data['g_a_or_b'] ?? ''),
            key_fingerprint: (int) ($data['key_fingerprint'] ?? 0),
        );
    }
}
