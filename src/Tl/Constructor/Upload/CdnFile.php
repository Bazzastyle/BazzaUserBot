<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Upload;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represent a chunk of a CDN file.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/upload.cdnFile.html
 *
 * @param string $bytes The data
 */
final readonly class CdnFile implements \Bazzastyle\BazzaUserBot\Tl\Type\Upload\CdnFile
{
    use ConstructorTrait;

    public const TL = 'upload.cdnFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
