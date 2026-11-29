<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWalletGaslessInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWalletGaslessInfo.html
 *
 * @param int $left
 * @param int $reset_at
 * @param int $min_amount
 * @param string $relayer_address
 * @param bool $available
 */
final readonly class UpdateWalletGaslessInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWalletGaslessInfo';
    public const FLAG_TRUE = ['available'];

    public function __construct(
        public int $left,
        public int $reset_at,
        public int $min_amount,
        public string $relayer_address,
        public bool $available = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            left: (int) ($data['left'] ?? 0),
            reset_at: (int) ($data['reset_at'] ?? 0),
            min_amount: (int) ($data['min_amount'] ?? 0),
            relayer_address: (string) ($data['relayer_address'] ?? ''),
            available: (bool) ($data['available'] ?? false),
        );
    }
}
