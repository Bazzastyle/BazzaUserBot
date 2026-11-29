<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about the value of a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.uniqueStarGiftValueInfo.html
 *
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code (a localized fiat currency used to represent prices and price
 *     estimations in this constructor).
 * @param int $value Estimated value of the gift, in the smallest unit of the currency specified in
 *     `currency`.
 * @param int $initial_sale_date Initial purchase date of the gift.
 * @param int $initial_sale_stars Initial purchase price in Stars.
 * @param int $initial_sale_price Initial purchase price in the smallest unit of the currency
 *     specified in `currency` (automatically converted from
 *     `initial_sale_stars`).
 * @param bool $last_sale_on_fragment If set, the last sale was completed on Fragment.
 * @param bool $value_is_average If set, the `value` is calculated from the average value of sold
 *     gifts of the same type. Otherwise, it is based on the sale price of
 *     the gift.
 * @param int|null $last_sale_date Last resale date of the gift.
 * @param int|null $last_sale_price Last resale price, in the smallest unit of the currency
 *     specified in `currency`.
 * @param int|null $floor_price The current minimum price of collectible gifts of the same type, in
 *     the smallest unit of the currency specified in `currency`.
 * @param int|null $average_price The current average sale price of collectible gifts of the same
 *     type, in the smallest unit of the currency specified in
 *     `currency`.
 * @param int|null $listed_count Number of gifts of the same type currently being resold on
 *     Telegram.
 * @param int|null $fragment_listed_count Number of gifts of the same type currently being resold on
 *     fragment.
 * @param string|null $fragment_listed_url Fragment link to the listing of gifts of the same type
 *     currently being resold on fragment.
 */
final readonly class UniqueStarGiftValueInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGiftValueInfo
{
    use ConstructorTrait;

    public const TL = 'payments.uniqueStarGiftValueInfo';
    public const FLAG_TRUE = ['last_sale_on_fragment', 'value_is_average'];

    public function __construct(
        public string $currency,
        public int $value,
        public int $initial_sale_date,
        public int $initial_sale_stars,
        public int $initial_sale_price,
        public bool $last_sale_on_fragment = false,
        public bool $value_is_average = false,
        public ?int $last_sale_date = null,
        public ?int $last_sale_price = null,
        public ?int $floor_price = null,
        public ?int $average_price = null,
        public ?int $listed_count = null,
        public ?int $fragment_listed_count = null,
        public ?string $fragment_listed_url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            value: (int) ($data['value'] ?? 0),
            initial_sale_date: (int) ($data['initial_sale_date'] ?? 0),
            initial_sale_stars: (int) ($data['initial_sale_stars'] ?? 0),
            initial_sale_price: (int) ($data['initial_sale_price'] ?? 0),
            last_sale_on_fragment: (bool) ($data['last_sale_on_fragment'] ?? false),
            value_is_average: (bool) ($data['value_is_average'] ?? false),
            last_sale_date: isset($data['last_sale_date']) ? (int) $data['last_sale_date'] : null,
            last_sale_price: isset($data['last_sale_price']) ? (int) $data['last_sale_price'] : null,
            floor_price: isset($data['floor_price']) ? (int) $data['floor_price'] : null,
            average_price: isset($data['average_price']) ? (int) $data['average_price'] : null,
            listed_count: isset($data['listed_count']) ? (int) $data['listed_count'] : null,
            fragment_listed_count: isset($data['fragment_listed_count']) ? (int) $data['fragment_listed_count'] : null,
            fragment_listed_url: isset($data['fragment_listed_url']) ? (string) $data['fragment_listed_url'] : null,
        );
    }
}
