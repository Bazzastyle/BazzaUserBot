<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies a set of Telegram Business opening hours.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessWorkHours.html
 *
 * @param string $timezone_id An ID of one of the timezones returned by
 *     [help.getTimezonesList](https://docs.madelineproto.xyz/API_docs/methods/help.getTimezonesList.html).
 *     The timezone ID is contained
 *     [timezone](https://docs.madelineproto.xyz/API_docs/constructors/timezone.html).`id`,
 *     a human-readable, localized name of the timezone is available in
 *     [timezone](https://docs.madelineproto.xyz/API_docs/constructors/timezone.html).`name`
 *     and the
 *     [timezone](https://docs.madelineproto.xyz/API_docs/constructors/timezone.html).`utc_offset`
 *     field contains the UTC offset in seconds, which may be displayed in
 *     hh:mm format by the client together with the human-readable name (i.e.
 *     `$name UTC -01:00`).
 * @param list<Type\BusinessWeeklyOpen> $weekly_open A list of time intervals (max 28) represented
 *     by [businessWeeklyOpen
 *     »](https://docs.madelineproto.xyz/API_docs/constructors/businessWeeklyOpen.html),
 *     indicating the opening hours of their business.
 * @param bool $open_now Ignored if set while invoking
 *     [account.updateBusinessWorkHours](https://docs.madelineproto.xyz/API_docs/methods/account.updateBusinessWorkHours.html),
 *     only returned by the server in
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html).`business_work_hours`,
 *     indicating whether the business is currently open according to the current
 *     time and the values in `weekly_open` and `timezone`.
 */
final readonly class BusinessWorkHours implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessWorkHours
{
    use ConstructorTrait;

    public const TL = 'businessWorkHours';
    public const FLAG_TRUE = ['open_now'];

    public function __construct(
        public string $timezone_id,
        public array $weekly_open,
        public bool $open_now = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            timezone_id: (string) ($data['timezone_id'] ?? ''),
            weekly_open: Hydrator::list($data['weekly_open'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessWeeklyOpen::class),
            open_now: (bool) ($data['open_now'] ?? false),
        );
    }
}
