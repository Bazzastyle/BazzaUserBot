<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Google ID email verification token
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emailVerificationGoogle.html
 *
 * @param string $token Token
 */
final readonly class EmailVerificationGoogle implements \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerification
{
    use ConstructorTrait;

    public const TL = 'emailVerificationGoogle';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
        );
    }
}
