<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Time to live in days of the current account
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/accountDaysTTL.html
 *
 * @param int $days This account will self-destruct in the specified number of days
 */
final readonly class AccountDaysTTL implements \Bazzastyle\BazzaUserBot\Tl\Type\AccountDaysTTL
{
    use ConstructorTrait;

    public const TL = 'accountDaysTTL';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $days,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            days: (int) ($data['days'] ?? 0),
        );
    }
}
