<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Receipt
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentReceipt.html
 *
 * @param int $date Date of generation
 * @param int $bot_id Bot ID
 * @param int $provider_id Provider ID
 * @param string $title Title
 * @param string $description Description
 * @param Type\Invoice $invoice Invoice
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $total_amount Total amount in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency
 *     (2 for the majority of currencies).
 * @param string $credentials_title Payment credential name
 * @param list<Type\User> $users Users
 * @param Type\WebDocument|null $photo Photo
 * @param Type\PaymentRequestedInfo|null $info Info
 * @param Type\ShippingOption|null $shipping Selected shipping option
 * @param int|null $tip_amount Tipped amount
 */
final readonly class PaymentReceipt implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentReceipt
{
    use ConstructorTrait;

    public const TL = 'payments.paymentReceipt';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public int $bot_id,
        public int $provider_id,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public string $currency,
        public int $total_amount,
        public string $credentials_title,
        public array $users,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo $info = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ShippingOption $shipping = null,
        public ?int $tip_amount = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            provider_id: (int) ($data['provider_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            invoice: Hydrator::object($data['invoice'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Invoice::class),
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            credentials_title: (string) ($data['credentials_title'] ?? ''),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            info: isset($data['info']) ? Hydrator::object($data['info'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo::class) : null,
            shipping: isset($data['shipping']) ? Hydrator::object($data['shipping'], \Bazzastyle\BazzaUserBot\Tl\Type\ShippingOption::class) : null,
            tip_amount: isset($data['tip_amount']) ? (int) $data['tip_amount'] : null,
        );
    }
}
