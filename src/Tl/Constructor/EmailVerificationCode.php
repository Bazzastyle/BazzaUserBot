<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Email verification code
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emailVerificationCode.html
 *
 * @param string $code Received verification code
 */
final readonly class EmailVerificationCode implements \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerification
{
    use ConstructorTrait;

    public const TL = 'emailVerificationCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $code,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
        );
    }
}
