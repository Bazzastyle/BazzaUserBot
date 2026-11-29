<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The 2FA password was reset successfully.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.resetPasswordOk.html
 */
final readonly class ResetPasswordOk implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResetPasswordResult
{
    use ConstructorTrait;

    public const TL = 'account.resetPasswordOk';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
