<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Assigns a big file (over 10 MB in size), saved in part using the method upload.saveBigFilePart.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFileBig.html
 *
 * @param int $id Random file id, created by the client
 * @param int $parts Number of parts saved
 * @param string $name Full file name
 */
final readonly class InputFileBig implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFile
{
    use ConstructorTrait;

    public const TL = 'inputFileBig';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $parts,
        public string $name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            parts: (int) ($data['parts'] ?? 0),
            name: (string) ($data['name'] ?? ''),
        );
    }
}
