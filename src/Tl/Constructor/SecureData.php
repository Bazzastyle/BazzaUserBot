<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure passport data, for more info see the passport docs »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureData.html
 *
 * @param string $data Data
 * @param string $data_hash Data hash
 * @param string $secret Secret
 */
final readonly class SecureData implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureData
{
    use ConstructorTrait;

    public const TL = 'secureData';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $data,
        public string $data_hash,
        public string $secret,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: (string) ($data['data'] ?? ''),
            data_hash: (string) ($data['data_hash'] ?? ''),
            secret: (string) ($data['secret'] ?? ''),
        );
    }
}
