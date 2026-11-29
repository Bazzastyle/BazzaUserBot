<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Storage;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Unknown type.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storage.fileUnknown.html
 */
final readonly class FileUnknown implements \Bazzastyle\BazzaUserBot\Tl\Type\Storage\FileType
{
    use ConstructorTrait;

    public const TL = 'storage.fileUnknown';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
