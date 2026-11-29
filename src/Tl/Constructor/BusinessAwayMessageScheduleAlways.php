<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Always send Telegram Business away messages to users writing to us in private.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessAwayMessageScheduleAlways.html
 */
final readonly class BusinessAwayMessageScheduleAlways implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessageSchedule
{
    use ConstructorTrait;

    public const TL = 'businessAwayMessageScheduleAlways';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
