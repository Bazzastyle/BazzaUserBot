<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * PBKDF2 with SHA512 and 100000 iterations KDF algo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/securePasswordKdfAlgoPBKDF2HMACSHA512iter100000.html
 *
 * @param string $salt Salt
 */
final readonly class SecurePasswordKdfAlgoPBKDF2HMACSHA512iter100000 implements \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo
{
    use ConstructorTrait;

    public const TL = 'securePasswordKdfAlgoPBKDF2HMACSHA512iter100000';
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
