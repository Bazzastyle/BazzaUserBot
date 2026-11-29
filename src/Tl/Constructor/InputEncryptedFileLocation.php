<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Location of encrypted secret chat file.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputEncryptedFileLocation.html
 *
 * @param int $id File ID, **id** parameter value from
 *     [encryptedFile](https://docs.madelineproto.xyz/API_docs/constructors/encryptedFile.html)
 * @param int $access_hash Checksum, **access_hash** parameter value from
 *     [encryptedFile](https://docs.madelineproto.xyz/API_docs/constructors/encryptedFile.html)
 */
final readonly class InputEncryptedFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputEncryptedFileLocation';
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
