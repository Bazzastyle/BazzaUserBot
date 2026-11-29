<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A bot was stopped or re-started.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotStopped.html
 *
 * @param int $user_id The user ID
 * @param int $date When did this action occur
 * @param bool $stopped Whether the bot was stopped or started
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateBotStopped implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotStopped';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $date,
        public bool $stopped,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            stopped: (bool) ($data['stopped'] ?? false),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
