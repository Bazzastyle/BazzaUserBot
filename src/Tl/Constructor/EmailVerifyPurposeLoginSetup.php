<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Email verification purpose: setup login email
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emailVerifyPurposeLoginSetup.html
 *
 * @param string $phone_number Phone number
 * @param string $phone_code_hash Phone code hash as specified by the
 *     [documentation](https://core.telegram.org/api/auth#email-verification)
 */
final readonly class EmailVerifyPurposeLoginSetup implements \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerifyPurpose
{
    use ConstructorTrait;

    public const TL = 'emailVerifyPurposeLoginSetup';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone_number,
        public string $phone_code_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_number: (string) ($data['phone_number'] ?? ''),
            phone_code_hash: (string) ($data['phone_code_hash'] ?? ''),
        );
    }
}
