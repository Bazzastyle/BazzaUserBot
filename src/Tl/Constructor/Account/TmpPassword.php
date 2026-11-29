<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Temporary payment password
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.tmpPassword.html
 *
 * @param string $tmp_password Temporary password
 * @param int $valid_until Validity period
 */
final readonly class TmpPassword implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\TmpPassword
{
    use ConstructorTrait;

    public const TL = 'account.tmpPassword';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $tmp_password,
        public int $valid_until,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            tmp_password: (string) ($data['tmp_password'] ?? ''),
            valid_until: (int) ($data['valid_until'] ?? 0),
        );
    }
}
