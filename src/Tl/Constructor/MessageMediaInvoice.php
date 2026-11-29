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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaInvoice.html
 *
 * @param string $title Product name, 1-32 characters
 * @param string $description Product description, 1-255 characters
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code, or `XTR` for [Telegram Stars](https://core.telegram.org/api/stars).
 * @param int $total_amount Total price in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency
 *     (2 for the majority of currencies).
 * @param string $start_param Unique bot deep-linking parameter that can be used to generate this
 *     invoice
 * @param bool $shipping_address_requested Whether the shipping address was requested
 * @param bool $test Whether this is an example invoice
 * @param Type\WebDocument|null $photo URL of the product photo for the invoice. Can be a photo of
 *     the goods or a marketing image for a service. People like it
 *     better when they see what they are paying for.
 * @param int|null $receipt_msg_id Message ID of receipt: if set, clients should change the text of
 *     the first
 *     [keyboardButtonBuy](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonBuy.html)
 *     button always attached to the
 *     [message](https://docs.madelineproto.xyz/API_docs/constructors/message.html)
 *     to a localized version of the word `Receipt`
 * @param Type\MessageExtendedMedia|null $extended_media Deprecated
 */
final readonly class MessageMediaInvoice implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaInvoice';
    public const FLAG_TRUE = ['shipping_address_requested', 'test'];

    public function __construct(
        public string $title,
        public string $description,
        public string $currency,
        public int $total_amount,
        public string $start_param,
        public bool $shipping_address_requested = false,
        public bool $test = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?int $receipt_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia $extended_media = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            start_param: (string) ($data['start_param'] ?? ''),
            shipping_address_requested: (bool) ($data['shipping_address_requested'] ?? false),
            test: (bool) ($data['test'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            receipt_msg_id: isset($data['receipt_msg_id']) ? (int) $data['receipt_msg_id'] : null,
            extended_media: isset($data['extended_media']) ? Hydrator::object($data['extended_media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia::class) : null,
        );
    }
}
