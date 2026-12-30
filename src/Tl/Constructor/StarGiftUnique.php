<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a collectible star gift, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html
 *
 * @param int $id Identifier of the collectible gift.
 * @param int $gift_id Unique ID of the gift.
 * @param string $title Collectible title.
 * @param string $slug Slug that can be used to create a [collectible gift deep link
 *     »](https://core.telegram.org/api/links#collectible-gift-link), or [elsewhere
 *     in the API where a collectible slug is
 *     accepted](https://core.telegram.org/api/gifts).
 * @param int $num Unique identifier of this collectible gift among all (already upgraded)
 *     collectible gifts of the same type.
 * @param list<Type\StarGiftAttribute> $attributes Collectible attributes
 * @param int $availability_issued Total number of gifts of the same type that were upgraded to a
 *     collectible gift.
 * @param int $availability_total Total number of gifts of the same type that can be upgraded or
 *     were already upgraded to a collectible gift.
 * @param bool $require_premium This gift can only be bought by users with a
 *     [Premium](https://core.telegram.org/api/premium) subscription.
 * @param bool $resale_ton_only Whether the gift can be bought only using Toncoins.
 * @param bool $theme_available A chat theme associated to this gift is available, [see here
 *     »](https://core.telegram.org/api/themes#chat-themes) for more info
 *     on how to use it.
 * @param bool $burned
 * @param bool $crafted
 * @param bool $onchain_sale
 * @param bool $fixed_sale
 * @param bool $my_sale
 * @param int|null $offer_min_amount
 * @param int|null $fee_bps
 * @param Type\Peer|null $owner_id The owner of the gift.
 * @param string|null $owner_name The name of the owner if neither `owner_id` nor `owner_address`
 *     are set.
 * @param string|null $owner_address For [NFTs on the TON
 *     blockchain](https://core.telegram.org/api/gifts#withdraw-a-collectible-gift-to-the-ton-blockchain),
 *     contains the address of the owner (append it to the
 *     [ton_blockchain_explorer_url client configuration value
 *     »](https://core.telegram.org/api/config#ton-blockchain-explorer-url)
 *     to obtain a link with information about the address).
 * @param string|null $gift_address For [NFTs on the TON
 *     blockchain](https://core.telegram.org/api/gifts#withdraw-a-collectible-gift-to-the-ton-blockchain),
 *     contains the address of the NFT (append it to the
 *     [ton_blockchain_explorer_url client configuration value
 *     »](https://core.telegram.org/api/config#ton-blockchain-explorer-url)
 *     to obtain a link with information about the address).
 * @param list<Type\StarsAmount>|null $resell_amount Resale price of the gift.
 * @param Type\Peer|null $released_by This gift was released by the specified peer.
 * @param int|null $value_amount Price of the gift.
 * @param string|null $value_currency Currency for the gift's price.
 * @param int|null $value_usd_amount
 * @param Type\Peer|null $theme_peer The current chat where the associated [chat
 *     theme](https://core.telegram.org/api/themes#chat-themes) is
 *     installed, if any (gift-based themes can only be installed in
 *     one chat at a time).
 * @param Type\PeerColor|null $peer_color
 * @param Type\Peer|null $host_id
 * @param int|null $offer_min_stars
 * @param int|null $craft_chance_permille
 * @param int|null $value_week_ago_usd_amount
 */
final readonly class StarGiftUnique implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGift
{
    use ConstructorTrait;

    public const TL = 'starGiftUnique';
    public const FLAG_TRUE = ['require_premium', 'resale_ton_only', 'theme_available', 'burned', 'crafted', 'onchain_sale', 'fixed_sale', 'my_sale'];

    public function __construct(
        public int $id,
        public int $gift_id,
        public string $title,
        public string $slug,
        public int $num,
        public array $attributes,
        public int $availability_issued,
        public int $availability_total,
        public bool $require_premium = false,
        public bool $resale_ton_only = false,
        public bool $theme_available = false,
        public bool $burned = false,
        public bool $crafted = false,
        public bool $onchain_sale = false,
        public bool $fixed_sale = false,
        public bool $my_sale = false,
        public ?int $offer_min_amount = null,
        public ?int $fee_bps = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $owner_id = null,
        public ?string $owner_name = null,
        public ?string $owner_address = null,
        public ?string $gift_address = null,
        public ?array $resell_amount = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $released_by = null,
        public ?int $value_amount = null,
        public ?string $value_currency = null,
        public ?int $value_usd_amount = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $theme_peer = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $peer_color = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $host_id = null,
        public ?int $offer_min_stars = null,
        public ?int $craft_chance_permille = null,
        public ?int $value_week_ago_usd_amount = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            gift_id: (int) ($data['gift_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            num: (int) ($data['num'] ?? 0),
            attributes: Hydrator::list($data['attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute::class),
            availability_issued: (int) ($data['availability_issued'] ?? 0),
            availability_total: (int) ($data['availability_total'] ?? 0),
            require_premium: (bool) ($data['require_premium'] ?? false),
            resale_ton_only: (bool) ($data['resale_ton_only'] ?? false),
            theme_available: (bool) ($data['theme_available'] ?? false),
            burned: (bool) ($data['burned'] ?? false),
            crafted: (bool) ($data['crafted'] ?? false),
            onchain_sale: (bool) ($data['onchain_sale'] ?? false),
            fixed_sale: (bool) ($data['fixed_sale'] ?? false),
            my_sale: (bool) ($data['my_sale'] ?? false),
            offer_min_amount: isset($data['offer_min_amount']) ? (int) $data['offer_min_amount'] : null,
            fee_bps: isset($data['fee_bps']) ? (int) $data['fee_bps'] : null,
            owner_id: isset($data['owner_id']) ? Hydrator::object($data['owner_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            owner_name: isset($data['owner_name']) ? (string) $data['owner_name'] : null,
            owner_address: isset($data['owner_address']) ? (string) $data['owner_address'] : null,
            gift_address: isset($data['gift_address']) ? (string) $data['gift_address'] : null,
            resell_amount: isset($data['resell_amount']) ? Hydrator::list($data['resell_amount'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
            released_by: isset($data['released_by']) ? Hydrator::object($data['released_by'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            value_amount: isset($data['value_amount']) ? (int) $data['value_amount'] : null,
            value_currency: isset($data['value_currency']) ? (string) $data['value_currency'] : null,
            value_usd_amount: isset($data['value_usd_amount']) ? (int) $data['value_usd_amount'] : null,
            theme_peer: isset($data['theme_peer']) ? Hydrator::object($data['theme_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            peer_color: isset($data['peer_color']) ? Hydrator::object($data['peer_color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            host_id: isset($data['host_id']) ? Hydrator::object($data['host_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            offer_min_stars: isset($data['offer_min_stars']) ? (int) $data['offer_min_stars'] : null,
            craft_chance_permille: isset($data['craft_chance_permille']) ? (int) $data['craft_chance_permille'] : null,
            value_week_ago_usd_amount: isset($data['value_week_ago_usd_amount']) ? (int) $data['value_week_ago_usd_amount'] : null,
        );
    }
}
