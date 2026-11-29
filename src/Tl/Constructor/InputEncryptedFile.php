<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sets forwarded encrypted file for attachment.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEncryptedFile.html
 *
 * @param int $id File ID, value of **id** parameter from
 *     [encryptedFile](https://docs.madelineproto.xyz/API_docs/constructors/encryptedFile.html)
 * @param int $access_hash Checking sum, value of **access_hash** parameter from
 *     [encryptedFile](https://docs.madelineproto.xyz/API_docs/constructors/encryptedFile.html)
 */
final readonly class InputEncryptedFile implements \Bazzastyle\BazzaUserBot\Tl\Type\InputEncryptedFile
{
    use ConstructorTrait;

    public const TL = 'inputEncryptedFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
