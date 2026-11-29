<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to top up the Telegram Stars balance of the current account.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsTopup.html
 *
 * @param int $stars Amount of stars to topup
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param Type\InputPeer|null $spend_purpose_peer Should be populated with the peer where the topup
 *     process was initiated due to low funds (i.e. a bot
 *     for bot payments, a channel for paid
 *     media/reactions, etc); leave this flag unpopulated
 *     if the topup flow was not initated when attempting
 *     to spend more Stars than currently available on
 *     the account's balance.
 */
final readonly class InputStorePaymentStarsTopup implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentStarsTopup';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $stars,
        public string $currency,
        public int $amount,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $spend_purpose_peer = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            spend_purpose_peer: isset($data['spend_purpose_peer']) ? Hydrator::object($data['spend_purpose_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
        );
    }
}
