<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sets new encrypted file saved by parts using upload.saveFilePart method.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEncryptedFileUploaded.html
 *
 * @param int $id Random file ID created by client
 * @param int $parts Number of saved parts
 * @param string $md5_checksum In case [md5-HASH](https://en.wikipedia.org/wiki/MD5) of the (already
 *     encrypted) file was transmitted, file content will be checked prior
 *     to use
 * @param int $key_fingerprint 32-bit fingerprint of the key used to encrypt a file
 */
final readonly class InputEncryptedFileUploaded implements \Bazzastyle\BazzaUserBot\Tl\Type\InputEncryptedFile
{
    use ConstructorTrait;

    public const TL = 'inputEncryptedFileUploaded';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $parts,
        public string $md5_checksum,
        public int $key_fingerprint,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            parts: (int) ($data['parts'] ?? 0),
            md5_checksum: (string) ($data['md5_checksum'] ?? ''),
            key_fingerprint: (int) ($data['key_fingerprint'] ?? 0),
        );
    }
}
