<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A group call was scheduled
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGroupCallScheduled.html
 *
 * @param Type\InputGroupCall $call The group call
 * @param int $schedule_date When is this group call scheduled to start
 */
final readonly class MessageActionGroupCallScheduled implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGroupCallScheduled';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public int $schedule_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            schedule_date: (int) ($data['schedule_date'] ?? 0),
        );
    }
}
