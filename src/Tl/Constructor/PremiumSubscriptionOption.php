<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Premium subscription option
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/premiumSubscriptionOption.html
 *
 * @param int $months Duration of subscription in months
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param string $bot_url [Deep link](https://core.telegram.org/api/links) used to initiate payment
 * @param bool $current Whether this subscription option is currently in use.
 * @param bool $can_purchase_upgrade Whether this subscription option can be used to upgrade the
 *     existing Telegram Premium subscription. When upgrading Telegram
 *     Premium subscriptions bought through stores, make sure that the
 *     store transaction ID is equal to `transaction`, to avoid
 *     upgrading someone else's account, if the client is currently
 *     logged into multiple accounts.
 * @param string|null $transaction Identifier of the last in-store transaction for the currently
 *     used subscription on the current account.
 * @param string|null $store_product Store product ID, only for official apps
 */
final readonly class PremiumSubscriptionOption implements \Bazzastyle\BazzaUserBot\Tl\Type\PremiumSubscriptionOption
{
    use ConstructorTrait;

    public const TL = 'premiumSubscriptionOption';
    public const FLAG_TRUE = ['current', 'can_purchase_upgrade'];

    public function __construct(
        public int $months,
        public string $currency,
        public int $amount,
        public string $bot_url,
        public bool $current = false,
        public bool $can_purchase_upgrade = false,
        public ?string $transaction = null,
        public ?string $store_product = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            months: (int) ($data['months'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            bot_url: (string) ($data['bot_url'] ?? ''),
            current: (bool) ($data['current'] ?? false),
            can_purchase_upgrade: (bool) ($data['can_purchase_upgrade'] ?? false),
            transaction: isset($data['transaction']) ? (string) $data['transaction'] : null,
            store_product: isset($data['store_product']) ? (string) $data['store_product'] : null,
        );
    }
}
