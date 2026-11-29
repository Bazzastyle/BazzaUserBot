<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates if the specified global post search » requires payment.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/searchPostsFlood.html
 *
 * @param int $total_daily Total number of daily free search slots.
 * @param int $remains Remaining number of free search slots.
 * @param int $stars_amount The number of [Telegram Stars](https://core.telegram.org/api/stars) to
 *     pay for each non-free search.
 * @param bool $query_is_free The specified query is free (and it **will not use up free search
 *     slots**).
 * @param int|null $wait_till If there are no more search slots, specifies the unixtime when more
 *     search slots will be available.
 */
final readonly class SearchPostsFlood implements \Bazzastyle\BazzaUserBot\Tl\Type\SearchPostsFlood
{
    use ConstructorTrait;

    public const TL = 'searchPostsFlood';
    public const FLAG_TRUE = ['query_is_free'];

    public function __construct(
        public int $total_daily,
        public int $remains,
        public int $stars_amount,
        public bool $query_is_free = false,
        public ?int $wait_till = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            total_daily: (int) ($data['total_daily'] ?? 0),
            remains: (int) ($data['remains'] ?? 0),
            stars_amount: (int) ($data['stars_amount'] ?? 0),
            query_is_free: (bool) ($data['query_is_free'] ?? false),
            wait_till: isset($data['wait_till']) ? (int) $data['wait_till'] : null,
        );
    }
}
