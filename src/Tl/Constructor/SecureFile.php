<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure passport file, for more info see the passport docs »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureFile.html
 *
 * @param int $id ID
 * @param int $access_hash Access hash
 * @param int $size File size
 * @param int $dc_id DC ID
 * @param int $date Date of upload
 * @param string $file_hash File hash
 * @param string $secret Secret
 */
final readonly class SecureFile implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureFile
{
    use ConstructorTrait;

    public const TL = 'secureFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $size,
        public int $dc_id,
        public int $date,
        public string $file_hash,
        public string $secret,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            size: (int) ($data['size'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            file_hash: (string) ($data['file_hash'] ?? ''),
            secret: (string) ($data['secret'] ?? ''),
        );
    }
}
