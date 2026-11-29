<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * DEPRECATED location of a photo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFileLocation.html
 *
 * @param int $volume_id Server volume
 * @param int $local_id File identifier
 * @param int $secret Check sum to access the file
 * @param string $file_reference [File reference](https://core.telegram.org/api/file-references)
 */
final readonly class InputFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputFileLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $volume_id,
        public int $local_id,
        public int $secret,
        public string $file_reference,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            volume_id: (int) ($data['volume_id'] ?? 0),
            local_id: (int) ($data['local_id'] ?? 0),
            secret: (int) ($data['secret'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
        );
    }
}
