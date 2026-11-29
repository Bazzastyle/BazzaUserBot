<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a photo for further interaction.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPhoto.html
 *
 * @param int $id Photo identifier
 * @param int $access_hash **access_hash** value from the
 *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/photo.html)
 *     constructor
 * @param string $file_reference [File reference](https://core.telegram.org/api/file-references)
 */
final readonly class InputPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto
{
    use ConstructorTrait;

    public const TL = 'inputPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $file_reference,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
        );
    }
}
