<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a real (i.e. possibly decimal) amount of Telegram Stars.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsAmount.html
 *
 * @param int $amount The integer amount of Telegram Stars.
 * @param int $nanos The decimal amount of Telegram Stars, expressed as nanostars (i.e. 1 nanostar
 *     is equal to `1/1'000'000'000`th (one billionth) of a Telegram Star). This field
 *     may also be negative (the allowed range is -999999999 to 999999999).
 */
final readonly class StarsAmount implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount
{
    use ConstructorTrait;

    public const TL = 'starsAmount';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $amount,
        public int $nanos,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            amount: (int) ($data['amount'] ?? 0),
            nanos: (int) ($data['nanos'] ?? 0),
        );
    }
}
