<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Upload;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a chunk of an HTTP webfile downloaded through telegram's secure MTProto servers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/upload.webFile.html
 *
 * @param int $size File size
 * @param string $mime_type Mime type
 * @param Type\Storage\FileType $file_type File type
 * @param int $mtime Modified time
 * @param string $bytes Data
 */
final readonly class WebFile implements \Bazzastyle\BazzaUserBot\Tl\Type\Upload\WebFile
{
    use ConstructorTrait;

    public const TL = 'upload.webFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $size,
        public string $mime_type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType $file_type,
        public int $mtime,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            size: (int) ($data['size'] ?? 0),
            mime_type: (string) ($data['mime_type'] ?? ''),
            file_type: Hydrator::object($data['file_type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType::class),
            mtime: (int) ($data['mtime'] ?? 0),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
