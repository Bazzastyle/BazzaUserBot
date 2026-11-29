<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.existingBalance attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.existingBalance.html
 *
 * @param string $url
 * @param bool $has_balance
 */
final readonly class ExistingBalance implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ExistingBalance
{
    use ConstructorTrait;

    public const TL = 'wallet.existingBalance';
    public const FLAG_TRUE = ['has_balance'];

    public function __construct(
        public string $url,
        public bool $has_balance = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            has_balance: (bool) ($data['has_balance'] ?? false),
        );
    }
}
