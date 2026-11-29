<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Upload;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * File content.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/upload.file.html
 *
 * @param Type\Storage\FileType $type File type
 * @param int $mtime Modification time
 * @param string $bytes Binary data, file content
 */
final readonly class File implements \Bazzastyle\BazzaUserBot\Tl\Type\Upload\File
{
    use ConstructorTrait;

    public const TL = 'upload.file';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType $type,
        public int $mtime,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType::class),
            mtime: (int) ($data['mtime'] ?? 0),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
