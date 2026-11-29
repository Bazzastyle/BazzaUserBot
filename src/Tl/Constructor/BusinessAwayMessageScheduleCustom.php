<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send Telegram Business away messages to users writing to us in private in the specified time
 *     span.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessAwayMessageScheduleCustom.html
 *
 * @param int $start_date Start date (UNIX timestamp).
 * @param int $end_date End date (UNIX timestamp).
 */
final readonly class BusinessAwayMessageScheduleCustom implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessageSchedule
{
    use ConstructorTrait;

    public const TL = 'businessAwayMessageScheduleCustom';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $start_date,
        public int $end_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            start_date: (int) ($data['start_date'] ?? 0),
            end_date: (int) ($data['end_date'] ?? 0),
        );
    }
}
