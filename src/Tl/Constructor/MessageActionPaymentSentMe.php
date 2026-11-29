<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user just sent a payment to me (a bot)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaymentSentMe.html
 *
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code, or `XTR` for [Telegram Stars](https://core.telegram.org/api/stars).
 * @param int $total_amount Price of the product in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency
 *     (2 for the majority of currencies).
 * @param string $payload Bot specified invoice payload
 * @param Type\PaymentCharge $charge Provider payment identifier
 * @param bool $recurring_init Whether this is the first payment of a recurring payment we just
 *     subscribed to
 * @param bool $recurring_used Whether this payment is part of a recurring payment
 * @param Type\PaymentRequestedInfo|null $info Order info provided by the user
 * @param string|null $shipping_option_id Identifier of the shipping option chosen by the user
 * @param int|null $subscription_until_date Expiration date of the [Telegram Star subscription
 *     »](https://core.telegram.org/api/stars#star-subscriptions).
 */
final readonly class MessageActionPaymentSentMe implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPaymentSentMe';
    public const FLAG_TRUE = ['recurring_init', 'recurring_used'];

    public function __construct(
        public string $currency,
        public int $total_amount,
        public string $payload,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PaymentCharge $charge,
        public bool $recurring_init = false,
        public bool $recurring_used = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo $info = null,
        public ?string $shipping_option_id = null,
        public ?int $subscription_until_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            charge: Hydrator::object($data['charge'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PaymentCharge::class),
            recurring_init: (bool) ($data['recurring_init'] ?? false),
            recurring_used: (bool) ($data['recurring_used'] ?? false),
            info: isset($data['info']) ? Hydrator::object($data['info'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo::class) : null,
            shipping_option_id: isset($data['shipping_option_id']) ? (string) $data['shipping_option_id'] : null,
            subscription_until_date: isset($data['subscription_until_date']) ? (int) $data['subscription_until_date'] : null,
        );
    }
}
