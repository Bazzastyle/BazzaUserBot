<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a gifted Telegram Premium purchase
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentGiftPremium.html
 *
 * @param Type\InputUser $user_id The user to which the Telegram Premium subscription was gifted
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Price of the product in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount = 145`. See
 *     the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 */
final readonly class InputStorePaymentGiftPremium implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentGiftPremium';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $user_id,
        public string $currency,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: Hydrator::object($data['user_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
