<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * SHA256 Hash of an uploaded file, to be checked for validity after download
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/fileHash.html
 *
 * @param int $offset Offset from where to start computing SHA-256 hash
 * @param int $limit Length
 * @param string $hash SHA-256 Hash of file chunk, to be checked for validity after download
 */
final readonly class FileHash implements \Bazzastyle\BazzaUserBot\Tl\Type\FileHash
{
    use ConstructorTrait;

    public const TL = 'fileHash';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $limit,
        public string $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            limit: (int) ($data['limit'] ?? 0),
            hash: (string) ($data['hash'] ?? ''),
        );
    }
}
