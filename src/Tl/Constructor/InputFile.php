<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a file saved in parts using the method upload.saveFilePart.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFile.html
 *
 * @param int $id Random file identifier created by the client
 * @param int $parts Number of parts saved
 * @param string $name Full name of the file
 * @param string $md5_checksum In case the file's
 *     [md5-hash](https://en.wikipedia.org/wiki/MD5#MD5_hashes) was passed,
 *     contents of the file will be checked prior to use
 */
final readonly class InputFile implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFile
{
    use ConstructorTrait;

    public const TL = 'inputFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $parts,
        public string $name,
        public string $md5_checksum,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            parts: (int) ($data['parts'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            md5_checksum: (string) ($data['md5_checksum'] ?? ''),
        );
    }
}
