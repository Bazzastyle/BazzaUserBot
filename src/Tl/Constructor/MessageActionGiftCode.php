<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains a Telegram Premium giftcode link.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiftCode.html
 *
 * @param int $days
 * @param string $slug Slug of the [Telegram Premium giftcode
 *     link](https://core.telegram.org/api/links#premium-giftcode-links)
 * @param bool $via_giveaway If set, this gift code was received from a [giveaway
 *     »](https://core.telegram.org/api/giveaways) started by a
 *     channel/supergroup we're subscribed to.
 * @param bool $unclaimed If set, the link was not
 *     [redeemed](https://core.telegram.org/api/links#premium-giftcode-links)
 *     yet.
 * @param Type\Peer|null $boost_peer Identifier of the channel/supergroup that created the gift code
 *     [either directly or through a
 *     giveaway](https://core.telegram.org/api/giveaways): if we
 *     import this giftcode link, we will also automatically
 *     [boost](https://core.telegram.org/api/boost) this
 *     channel/supergroup.
 * @param string|null $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int|null $amount Total price in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency (2
 *     for the majority of currencies).
 * @param string|null $crypto_currency If set, the gift was made using the specified cryptocurrency.
 * @param int|null $crypto_amount If `crypto_currency` is set, contains the paid amount, in the
 *     smallest units of the cryptocurrency.
 * @param Type\TextWithEntities|null $message Message attached with the gift
 */
final readonly class MessageActionGiftCode implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGiftCode';
    public const FLAG_TRUE = ['via_giveaway', 'unclaimed'];

    public function __construct(
        public int $days,
        public string $slug,
        public bool $via_giveaway = false,
        public bool $unclaimed = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $boost_peer = null,
        public ?string $currency = null,
        public ?int $amount = null,
        public ?string $crypto_currency = null,
        public ?int $crypto_amount = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            days: (int) ($data['days'] ?? 0),
            slug: (string) ($data['slug'] ?? ''),
            via_giveaway: (bool) ($data['via_giveaway'] ?? false),
            unclaimed: (bool) ($data['unclaimed'] ?? false),
            boost_peer: isset($data['boost_peer']) ? Hydrator::object($data['boost_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            currency: isset($data['currency']) ? (string) $data['currency'] : null,
            amount: isset($data['amount']) ? (int) $data['amount'] : null,
            crypto_currency: isset($data['crypto_currency']) ? (string) $data['crypto_currency'] : null,
            crypto_amount: isset($data['crypto_amount']) ? (int) $data['crypto_amount'] : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
