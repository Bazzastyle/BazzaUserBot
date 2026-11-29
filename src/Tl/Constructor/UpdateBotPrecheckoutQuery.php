<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This object contains information about an incoming pre-checkout query.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotPrecheckoutQuery.html
 *
 * @param int $query_id Unique query identifier
 * @param int $user_id User who sent the query
 * @param string $payload Bot specified invoice payload
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code, or `XTR` for [Telegram Stars](https://core.telegram.org/api/stars).
 * @param int $total_amount Total amount in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency
 *     (2 for the majority of currencies).
 * @param Type\PaymentRequestedInfo|null $info Order info provided by the user
 * @param string|null $shipping_option_id Identifier of the shipping option chosen by the user
 */
final readonly class UpdateBotPrecheckoutQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotPrecheckoutQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public string $payload,
        public string $currency,
        public int $total_amount,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo $info = null,
        public ?string $shipping_option_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            info: isset($data['info']) ? Hydrator::object($data['info'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo::class) : null,
            shipping_option_id: isset($data['shipping_option_id']) ? (string) $data['shipping_option_id'] : null,
        );
    }
}
