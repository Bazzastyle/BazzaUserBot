<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A time interval, indicating the opening hours of a business.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessWeeklyOpen.html
 *
 * @param int $start_minute Start minute in minutes of the week, `0` to `7*24*60` inclusively.
 * @param int $end_minute End minute in minutes of the week, `1` to `8*24*60` inclusively (`8` and
 *     not `7` because this allows to specify intervals that, for example, start
 *     on `Sunday 21:00` and end on `Monday 04:00` (`6*24*60+21*60` to
 *     `7*24*60+4*60`) without passing an invalid `end_minute < start_minute`).
 *     See [here »](https://core.telegram.org/api/business#opening-hours) for
 *     more info.
 */
final readonly class BusinessWeeklyOpen implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessWeeklyOpen
{
    use ConstructorTrait;

    public const TL = 'businessWeeklyOpen';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $start_minute,
        public int $end_minute,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            start_minute: (int) ($data['start_minute'] ?? 0),
            end_minute: (int) ($data['end_minute'] ?? 0),
        );
    }
}
