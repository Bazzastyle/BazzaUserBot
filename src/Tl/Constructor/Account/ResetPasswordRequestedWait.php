<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You successfully requested a password reset, please wait until the specified date before
 *     finalizing the reset.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.resetPasswordRequestedWait.html
 *
 * @param int $until_date Wait until this date before finalizing the reset.
 */
final readonly class ResetPasswordRequestedWait implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ResetPasswordResult
{
    use ConstructorTrait;

    public const TL = 'account.resetPasswordRequestedWait';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $until_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            until_date: (int) ($data['until_date'] ?? 0),
        );
    }
}
