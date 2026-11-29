<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes an amount of toncoin in nanotons (i.e. 1/1_000_000_000 of a toncoin).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTonAmount.html
 *
 * @param int $amount The amount in nanotons.
 */
final readonly class StarsTonAmount implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount
{
    use ConstructorTrait;

    public const TL = 'starsTonAmount';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
