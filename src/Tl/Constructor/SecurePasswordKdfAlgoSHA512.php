<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * SHA512 KDF algo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/securePasswordKdfAlgoSHA512.html
 *
 * @param string $salt Salt
 */
final readonly class SecurePasswordKdfAlgoSHA512 implements \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo
{
    use ConstructorTrait;

    public const TL = 'securePasswordKdfAlgoSHA512';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $salt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            salt: (string) ($data['salt'] ?? ''),
        );
    }
}
