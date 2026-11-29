<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates payment for a login code.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentAuthCode.html
 *
 * @param string $phone_number Phone number.
 * @param string $phone_code_hash `phone_code_hash` returned by
 *     [auth.sendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.sendCode.html).
 * @param int $premium_days
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Price of the product in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount = 145`. See
 *     the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param bool $restore Set this flag to restore a previously made purchase.
 */
final readonly class InputStorePaymentAuthCode implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentAuthCode';
    public const FLAG_TRUE = ['restore'];

    public function __construct(
        public string $phone_number,
        public string $phone_code_hash,
        public int $premium_days,
        public string $currency,
        public int $amount,
        public bool $restore = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_number: (string) ($data['phone_number'] ?? ''),
            phone_code_hash: (string) ($data['phone_code_hash'] ?? ''),
            premium_days: (int) ($data['premium_days'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            restore: (bool) ($data['restore'] ?? false),
        );
    }
}
