<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Invoice
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/invoice.html
 *
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code, or `XTR` for [Telegram Stars](https://core.telegram.org/api/stars).
 * @param list<Type\LabeledPrice> $prices Price breakdown, a list of components (e.g. product price,
 *     tax, discount, delivery cost, delivery tax, bonus, etc.)
 * @param bool $test Test invoice
 * @param bool $name_requested Set this flag if you require the user's full name to complete the
 *     order
 * @param bool $phone_requested Set this flag if you require the user's phone number to complete the
 *     order
 * @param bool $email_requested Set this flag if you require the user's email address to complete
 *     the order
 * @param bool $shipping_address_requested Set this flag if you require the user's shipping address
 *     to complete the order
 * @param bool $flexible Set this flag if the final price depends on the shipping method
 * @param bool $phone_to_provider Set this flag if user's phone number should be sent to provider
 * @param bool $email_to_provider Set this flag if user's email address should be sent to provider
 * @param bool $recurring Whether this is a recurring payment
 * @param int|null $max_tip_amount The maximum accepted amount for tips in the smallest units of the
 *     currency (integer, not float/double). For example, for a price of
 *     `US$ 1.45` pass `amount = 145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each
 *     currency (2 for the majority of currencies).
 * @param list<int>|null $suggested_tip_amounts A vector of suggested amounts of tips in the
 *     *smallest units* of the currency (integer, not
 *     float/double). At most 4 suggested tip amounts can
 *     be specified. The suggested tip amounts must be
 *     positive, passed in a strictly increased order and
 *     must not exceed `max_tip_amount`.
 * @param string|null $terms_url Terms of service URL
 * @param int|null $subscription_period The number of seconds between consecutive Telegram Star
 *     debiting for [bot
 *     subscription](https://core.telegram.org/api/subscriptions#bot-subscriptions)
 *     invoices
 */
final readonly class Invoice implements \Bazzastyle\BazzaUserBot\Tl\Type\Invoice
{
    use ConstructorTrait;

    public const TL = 'invoice';
    public const FLAG_TRUE = ['test', 'name_requested', 'phone_requested', 'email_requested', 'shipping_address_requested', 'flexible', 'phone_to_provider', 'email_to_provider', 'recurring'];

    public function __construct(
        public string $currency,
        public array $prices,
        public bool $test = false,
        public bool $name_requested = false,
        public bool $phone_requested = false,
        public bool $email_requested = false,
        public bool $shipping_address_requested = false,
        public bool $flexible = false,
        public bool $phone_to_provider = false,
        public bool $email_to_provider = false,
        public bool $recurring = false,
        public ?int $max_tip_amount = null,
        public ?array $suggested_tip_amounts = null,
        public ?string $terms_url = null,
        public ?int $subscription_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            prices: Hydrator::list($data['prices'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\LabeledPrice::class),
            test: (bool) ($data['test'] ?? false),
            name_requested: (bool) ($data['name_requested'] ?? false),
            phone_requested: (bool) ($data['phone_requested'] ?? false),
            email_requested: (bool) ($data['email_requested'] ?? false),
            shipping_address_requested: (bool) ($data['shipping_address_requested'] ?? false),
            flexible: (bool) ($data['flexible'] ?? false),
            phone_to_provider: (bool) ($data['phone_to_provider'] ?? false),
            email_to_provider: (bool) ($data['email_to_provider'] ?? false),
            recurring: (bool) ($data['recurring'] ?? false),
            max_tip_amount: isset($data['max_tip_amount']) ? (int) $data['max_tip_amount'] : null,
            suggested_tip_amounts: isset($data['suggested_tip_amounts']) ? Hydrator::deep($data['suggested_tip_amounts']) : null,
            terms_url: isset($data['terms_url']) ? (string) $data['terms_url'] : null,
            subscription_period: isset($data['subscription_period']) ? (int) $data['subscription_period'] : null,
        );
    }
}
