<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Fragment;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a fragment collectible.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/fragment.collectibleInfo.html
 *
 * @param int $purchase_date Purchase date (unixtime)
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code for `amount`
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param string $crypto_currency Cryptocurrency name.
 * @param int $crypto_amount Price, in the smallest units of the cryptocurrency.
 * @param string $url [Fragment](https://fragment.com) URL with more info about the collectible
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param bool $bot_allowed
 * @param bool $is_assigned_to_my_wallet
 * @param Type\ShareThemeBackdropOption|null $backdrop
 * @param Type\Peer|null $assigned_to
 * @param string|null $owner_address
 */
final readonly class CollectibleInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\CollectibleInfo
{
    use ConstructorTrait;

    public const TL = 'fragment.collectibleInfo';
    public const FLAG_TRUE = ['bot_allowed', 'is_assigned_to_my_wallet'];

    public function __construct(
        public int $purchase_date,
        public string $currency,
        public int $amount,
        public string $crypto_currency,
        public int $crypto_amount,
        public string $url,
        public array $chats,
        public array $users,
        public bool $bot_allowed = false,
        public bool $is_assigned_to_my_wallet = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdropOption $backdrop = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $assigned_to = null,
        public ?string $owner_address = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            purchase_date: (int) ($data['purchase_date'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            crypto_currency: (string) ($data['crypto_currency'] ?? ''),
            crypto_amount: (int) ($data['crypto_amount'] ?? 0),
            url: (string) ($data['url'] ?? ''),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            bot_allowed: (bool) ($data['bot_allowed'] ?? false),
            is_assigned_to_my_wallet: (bool) ($data['is_assigned_to_my_wallet'] ?? false),
            backdrop: isset($data['backdrop']) ? Hydrator::object($data['backdrop'], \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdropOption::class) : null,
            assigned_to: isset($data['assigned_to']) ? Hydrator::object($data['assigned_to'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            owner_address: isset($data['owner_address']) ? (string) $data['owner_address'] : null,
        );
    }
}
