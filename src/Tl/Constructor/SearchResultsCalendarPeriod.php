<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about found messages sent on a specific day, used to split the messages in
 *     messages.searchResultsCalendar constructors by days.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/searchResultsCalendarPeriod.html
 *
 * @param int $date The day this object is referring to.
 * @param int $min_msg_id First message ID that was sent on this day.
 * @param int $max_msg_id Last message ID that was sent on this day.
 * @param int $count All messages that were sent on this day.
 */
final readonly class SearchResultsCalendarPeriod implements \Bazzastyle\BazzaUserBot\Tl\Type\SearchResultsCalendarPeriod
{
    use ConstructorTrait;

    public const TL = 'searchResultsCalendarPeriod';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public int $min_msg_id,
        public int $max_msg_id,
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            min_msg_id: (int) ($data['min_msg_id'] ?? 0),
            max_msg_id: (int) ($data['max_msg_id'] ?? 0),
            count: (int) ($data['count'] ?? 0),
        );
    }
}
