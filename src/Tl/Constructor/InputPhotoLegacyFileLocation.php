<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * DEPRECATED legacy photo file location
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPhotoLegacyFileLocation.html
 *
 * @param int $id Photo ID
 * @param int $access_hash Access hash
 * @param string $file_reference File reference
 * @param int $volume_id Volume ID
 * @param int $local_id Local ID
 * @param int $secret Secret
 */
final readonly class InputPhotoLegacyFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputPhotoLegacyFileLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $file_reference,
        public int $volume_id,
        public int $local_id,
        public int $secret,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
            volume_id: (int) ($data['volume_id'] ?? 0),
            local_id: (int) ($data['local_id'] ?? 0),
            secret: (int) ($data['secret'] ?? 0),
        );
    }
}
