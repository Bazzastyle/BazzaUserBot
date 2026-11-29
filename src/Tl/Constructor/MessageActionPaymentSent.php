<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A payment was sent
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaymentSent.html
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
 * @param bool $recurring_init Whether this is the first payment of a recurring payment we just
 *     subscribed to
 * @param bool $recurring_used Whether this payment is part of a recurring payment
 * @param string|null $invoice_slug An invoice slug taken from an [invoice deep
 *     link](https://core.telegram.org/api/links#invoice-links) or from
 *     the [`premium_invoice_slug` app config parameter
 *     »](https://core.telegram.org/api/config#premium-invoice-slug)
 * @param int|null $subscription_until_date Expiration date of the [Telegram Star subscription
 *     »](https://core.telegram.org/api/stars#star-subscriptions).
 */
final readonly class MessageActionPaymentSent implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPaymentSent';
    public const FLAG_TRUE = ['recurring_init', 'recurring_used'];

    public function __construct(
        public string $currency,
        public int $total_amount,
        public bool $recurring_init = false,
        public bool $recurring_used = false,
        public ?string $invoice_slug = null,
        public ?int $subscription_until_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            recurring_init: (bool) ($data['recurring_init'] ?? false),
            recurring_used: (bool) ($data['recurring_used'] ?? false),
            invoice_slug: isset($data['invoice_slug']) ? (string) $data['invoice_slug'] : null,
            subscription_until_date: isset($data['subscription_until_date']) ? (int) $data['subscription_until_date'] : null,
        );
    }
}
