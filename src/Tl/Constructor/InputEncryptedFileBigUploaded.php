<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Assigns a new big encrypted file (over 10 MB in size), saved in parts using the method
 *     upload.saveBigFilePart.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEncryptedFileBigUploaded.html
 *
 * @param int $id Random file id, created by the client
 * @param int $parts Number of saved parts
 * @param int $key_fingerprint 32-bit imprint of the key used to encrypt the file
 */
final readonly class InputEncryptedFileBigUploaded implements \Bazzastyle\BazzaUserBot\Tl\Type\InputEncryptedFile
{
    use ConstructorTrait;

    public const TL = 'inputEncryptedFileBigUploaded';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $parts,
        public int $key_fingerprint,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            parts: (int) ($data['parts'] ?? 0),
            key_fingerprint: (int) ($data['key_fingerprint'] ?? 0),
        );
    }
}
