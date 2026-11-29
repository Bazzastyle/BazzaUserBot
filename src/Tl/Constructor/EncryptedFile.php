<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Encrypted file.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/encryptedFile.html
 *
 * @param int $id File ID
 * @param int $access_hash Checking sum depending on user ID
 * @param int $size File size in bytes
 * @param int $dc_id Number of data center
 * @param int $key_fingerprint 32-bit fingerprint of key used for file encryption
 */
final readonly class EncryptedFile implements \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedFile
{
    use ConstructorTrait;

    public const TL = 'encryptedFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $size,
        public int $dc_id,
        public int $key_fingerprint,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            size: (int) ($data['size'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            key_fingerprint: (int) ($data['key_fingerprint'] ?? 0),
        );
    }
}
