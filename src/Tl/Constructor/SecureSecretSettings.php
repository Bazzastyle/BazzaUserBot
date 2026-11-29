<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureSecretSettings.html
 *
 * @param Type\SecurePasswordKdfAlgo $secure_algo Secure KDF algo
 * @param string $secure_secret Secure secret
 * @param int $secure_secret_id Secret ID
 */
final readonly class SecureSecretSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureSecretSettings
{
    use ConstructorTrait;

    public const TL = 'secureSecretSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo $secure_algo,
        public string $secure_secret,
        public int $secure_secret_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            secure_algo: Hydrator::object($data['secure_algo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo::class),
            secure_secret: (string) ($data['secure_secret'] ?? ''),
            secure_secret_id: (int) ($data['secure_secret_id'] ?? 0),
        );
    }
}
