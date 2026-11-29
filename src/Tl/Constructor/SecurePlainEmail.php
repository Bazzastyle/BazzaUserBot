<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Email address to use in telegram passport: it must be verified, first ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/securePlainEmail.html
 *
 * @param string $email Email address
 */
final readonly class SecurePlainEmail implements \Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData
{
    use ConstructorTrait;

    public const TL = 'securePlainEmail';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $email,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            email: (string) ($data['email'] ?? ''),
        );
    }
}
