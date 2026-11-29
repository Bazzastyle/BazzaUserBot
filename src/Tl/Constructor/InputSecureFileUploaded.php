<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Uploaded secure file, for more info see the passport docs »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSecureFileUploaded.html
 *
 * @param int $id Secure file ID
 * @param int $parts Secure file part count
 * @param string $md5_checksum MD5 hash of encrypted uploaded file, to be checked server-side
 * @param string $file_hash File hash
 * @param string $secret Secret
 */
final readonly class InputSecureFileUploaded implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile
{
    use ConstructorTrait;

    public const TL = 'inputSecureFileUploaded';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $parts,
        public string $md5_checksum,
        public string $file_hash,
        public string $secret,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            parts: (int) ($data['parts'] ?? 0),
            md5_checksum: (string) ($data['md5_checksum'] ?? ''),
            file_hash: (string) ($data['file_hash'] ?? ''),
            secret: (string) ($data['secret'] ?? ''),
        );
    }
}
