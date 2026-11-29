<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Storage;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * WEBP image. MIME type: image/webp.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storage.fileWebp.html
 */
final readonly class FileWebp implements \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType
{
    use ConstructorTrait;

    public const TL = 'storage.fileWebp';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
