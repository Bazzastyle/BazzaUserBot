<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send an invoice
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineMessageMediaInvoice.html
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
 * @param bool $shipping_address_requested Set this flag if you require the user's shipping address
 *     to complete the order
 * @param bool $test Test invoice
 * @param Type\WebDocument|null $photo Product photo
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class BotInlineMessageMediaInvoice implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'botInlineMessageMediaInvoice';
    public const FLAG_TRUE = ['shipping_address_requested', 'test'];

    public function __construct(
        public string $title,
        public string $description,
        public string $currency,
        public int $total_amount,
        public bool $shipping_address_requested = false,
        public bool $test = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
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
            shipping_address_requested: (bool) ($data['shipping_address_requested'] ?? false),
            test: (bool) ($data['test'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
