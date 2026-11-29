<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure value hash
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueHash.html
 *
 * @param Type\SecureValueType $type Secure value type
 * @param string $hash Hash
 */
final readonly class SecureValueHash implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueHash
{
    use ConstructorTrait;

    public const TL = 'secureValueHash';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public string $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            hash: (string) ($data['hash'] ?? ''),
        );
    }
}
