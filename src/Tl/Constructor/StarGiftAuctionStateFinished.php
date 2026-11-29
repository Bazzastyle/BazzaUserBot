<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionStateFinished attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionStateFinished.html
 *
 * @param int $start_date
 * @param int $end_date
 * @param int $average_price
 * @param int|null $listed_count
 * @param int|null $fragment_listed_count
 * @param string|null $fragment_listed_url
 */
final readonly class StarGiftAuctionStateFinished implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionStateFinished';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $start_date,
        public int $end_date,
        public int $average_price,
        public ?int $listed_count = null,
        public ?int $fragment_listed_count = null,
        public ?string $fragment_listed_url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            start_date: (int) ($data['start_date'] ?? 0),
            end_date: (int) ($data['end_date'] ?? 0),
            average_price: (int) ($data['average_price'] ?? 0),
            listed_count: isset($data['listed_count']) ? (int) $data['listed_count'] : null,
            fragment_listed_count: isset($data['fragment_listed_count']) ? (int) $data['fragment_listed_count'] : null,
            fragment_listed_url: isset($data['fragment_listed_url']) ? (string) $data['fragment_listed_url'] : null,
        );
    }
}
