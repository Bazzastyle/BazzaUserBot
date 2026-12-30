<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a star gift, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGift.html
 *
 * @param int $id Identifier of the gift
 * @param Type\Document $sticker [Sticker](https://core.telegram.org/api/stickers) that represents
 *     the gift.
 * @param int $stars Price of the gift in [Telegram Stars](https://core.telegram.org/api/stars).
 * @param int $convert_stars The receiver of this gift may convert it to this many Telegram Stars,
 *     instead of displaying it on their profile page. `convert_stars` will be
 *     equal to `stars` only if the gift was bought using recently bought
 *     Telegram Stars, otherwise it will be less than `stars`.
 * @param bool $limited Whether this is a limited-supply gift.
 * @param bool $sold_out Whether this gift sold out and cannot be bought anymore.
 * @param bool $birthday Whether this is a birthday-themed gift
 * @param bool $require_premium This gift can only be bought by users with a
 *     [Premium](https://core.telegram.org/api/premium) subscription.
 * @param bool $limited_per_user If set, the maximum number of gifts of this type that can be owned
 *     by a single user is limited and specified in `per_user_total`, and
 *     the remaining slots for the current user in `per_user_remains`.
 * @param bool $peer_color_available
 * @param bool $auction
 * @param bool $new
 * @param int|null $availability_remains For limited-supply gifts: the remaining number of gifts
 *     that may be bought.
 * @param int|null $availability_total For limited-supply gifts: the total number of gifts that was
 *     available in the initial supply.
 * @param int|null $availability_resale The total number of (upgraded to
 *     [collectibles](https://core.telegram.org/api/gifts#collectible-gifts))
 *     gifts of this type currently on
 *     [resale](https://core.telegram.org/api/gifts#reselling-collectible-gifts)
 * @param int|null $first_sale_date For sold out gifts only: when was the gift first bought.
 * @param int|null $last_sale_date For sold out gifts only: when was the gift last bought.
 * @param int|null $upgrade_stars The number of Telegram Stars the user can pay to [convert the gift
 *     into a collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param int|null $resell_min_stars The minimum price in
 *     [Stars](https://core.telegram.org/api/stars) for gifts of this
 *     type currently on
 *     [resale](https://core.telegram.org/api/gifts#reselling-collectible-gifts).
 * @param string|null $title Title of the gift
 * @param Type\Peer|null $released_by This gift was released by the specified peer.
 * @param int|null $per_user_total Maximum number of gifts of this type that can be owned by any
 *     user.
 * @param int|null $per_user_remains Remaining number of gifts of this type that can be owned by the
 *     current user.
 * @param int|null $locked_until_date If set, the specified gift *possibly* cannot be sent until the
 *     specified date, see [here
 *     »](https://core.telegram.org/api/gifts) for the full flow.
 * @param string|null $auction_slug
 * @param int|null $gifts_per_round
 * @param int|null $auction_start_date
 * @param int|null $upgrade_variants
 * @param Type\StarGiftBackground|null $background
 */
final readonly class StarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGift
{
    use ConstructorTrait;

    public const TL = 'starGift';
    public const FLAG_TRUE = ['limited', 'sold_out', 'birthday', 'require_premium', 'limited_per_user', 'peer_color_available', 'auction', 'new'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $sticker,
        public int $stars,
        public int $convert_stars,
        public bool $limited = false,
        public bool $sold_out = false,
        public bool $birthday = false,
        public bool $require_premium = false,
        public bool $limited_per_user = false,
        public bool $peer_color_available = false,
        public bool $auction = false,
        public bool $new = false,
        public ?int $availability_remains = null,
        public ?int $availability_total = null,
        public ?int $availability_resale = null,
        public ?int $first_sale_date = null,
        public ?int $last_sale_date = null,
        public ?int $upgrade_stars = null,
        public ?int $resell_min_stars = null,
        public ?string $title = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $released_by = null,
        public ?int $per_user_total = null,
        public ?int $per_user_remains = null,
        public ?int $locked_until_date = null,
        public ?string $auction_slug = null,
        public ?int $gifts_per_round = null,
        public ?int $auction_start_date = null,
        public ?int $upgrade_variants = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarGiftBackground $background = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            sticker: Hydrator::object($data['sticker'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            stars: (int) ($data['stars'] ?? 0),
            convert_stars: (int) ($data['convert_stars'] ?? 0),
            limited: (bool) ($data['limited'] ?? false),
            sold_out: (bool) ($data['sold_out'] ?? false),
            birthday: (bool) ($data['birthday'] ?? false),
            require_premium: (bool) ($data['require_premium'] ?? false),
            limited_per_user: (bool) ($data['limited_per_user'] ?? false),
            peer_color_available: (bool) ($data['peer_color_available'] ?? false),
            auction: (bool) ($data['auction'] ?? false),
            new: (bool) ($data['new'] ?? false),
            availability_remains: isset($data['availability_remains']) ? (int) $data['availability_remains'] : null,
            availability_total: isset($data['availability_total']) ? (int) $data['availability_total'] : null,
            availability_resale: isset($data['availability_resale']) ? (int) $data['availability_resale'] : null,
            first_sale_date: isset($data['first_sale_date']) ? (int) $data['first_sale_date'] : null,
            last_sale_date: isset($data['last_sale_date']) ? (int) $data['last_sale_date'] : null,
            upgrade_stars: isset($data['upgrade_stars']) ? (int) $data['upgrade_stars'] : null,
            resell_min_stars: isset($data['resell_min_stars']) ? (int) $data['resell_min_stars'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            released_by: isset($data['released_by']) ? Hydrator::object($data['released_by'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            per_user_total: isset($data['per_user_total']) ? (int) $data['per_user_total'] : null,
            per_user_remains: isset($data['per_user_remains']) ? (int) $data['per_user_remains'] : null,
            locked_until_date: isset($data['locked_until_date']) ? (int) $data['locked_until_date'] : null,
            auction_slug: isset($data['auction_slug']) ? (string) $data['auction_slug'] : null,
            gifts_per_round: isset($data['gifts_per_round']) ? (int) $data['gifts_per_round'] : null,
            auction_start_date: isset($data['auction_start_date']) ? (int) $data['auction_start_date'] : null,
            upgrade_variants: isset($data['upgrade_variants']) ? (int) $data['upgrade_variants'] : null,
            background: isset($data['background']) ? Hydrator::object($data['background'], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftBackground::class) : null,
        );
    }
}
