<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You gifted or were gifted some Telegram Stars.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiftStars.html
 *
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Price of the gift in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount = 145`. See
 *     the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param int $stars Amount of gifted stars
 * @param string|null $crypto_currency If the gift was bought using a cryptocurrency, the
 *     cryptocurrency name.
 * @param int|null $crypto_amount If the gift was bought using a cryptocurrency, price of the gift
 *     in the smallest units of a cryptocurrency.
 * @param string|null $transaction_id Identifier of the transaction, only visible to the receiver of
 *     the gift.
 */
final readonly class MessageActionGiftStars implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGiftStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $currency,
        public int $amount,
        public int $stars,
        public ?string $crypto_currency = null,
        public ?int $crypto_amount = null,
        public ?string $transaction_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            stars: (int) ($data['stars'] ?? 0),
            crypto_currency: isset($data['crypto_currency']) ? (string) $data['crypto_currency'] : null,
            crypto_amount: isset($data['crypto_amount']) ? (int) $data['crypto_amount'] : null,
            transaction_id: isset($data['transaction_id']) ? (string) $data['transaction_id'] : null,
        );
    }
}
