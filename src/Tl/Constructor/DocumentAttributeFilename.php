<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A simple document with a file name
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeFilename.html
 *
 * @param string $file_name The file name
 */
final readonly class DocumentAttributeFilename implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeFilename';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $file_name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            file_name: (string) ($data['file_name'] ?? ''),
        );
    }
}
