<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You recently requested a password reset that was canceled, please wait until the specified date
 *     before requesting another reset.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.resetPasswordFailedWait.html
 *
 * @param int $retry_date Wait until this date before requesting another reset.
 */
final readonly class ResetPasswordFailedWait implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResetPasswordResult
{
    use ConstructorTrait;

    public const TL = 'account.resetPasswordFailedWait';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $retry_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            retry_date: (int) ($data['retry_date'] ?? 0),
        );
    }
}
