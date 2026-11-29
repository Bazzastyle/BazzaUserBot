<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Business away message, automatically sent to users writing to us when we're
 *     offline, during closing hours, while we're on vacation, or in some other custom time period when
 *     we cannot immediately answer to the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBusinessAwayMessage.html
 *
 * @param int $shortcut_id ID of a [quick reply shorcut, containing the away messages to send, see
 *     here » for more
 *     info](https://core.telegram.org/api/business#quick-reply-shortcuts).
 * @param Type\BusinessAwayMessageSchedule $schedule Specifies when should the away messages be
 *     sent.
 * @param Type\InputBusinessRecipients $recipients Allowed recipients for the away messages.
 * @param bool $offline_only If set, the messages will not be sent if the account was online in the
 *     last 10 minutes.
 */
final readonly class InputBusinessAwayMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessAwayMessage
{
    use ConstructorTrait;

    public const TL = 'inputBusinessAwayMessage';
    public const FLAG_TRUE = ['offline_only'];

    public function __construct(
        public int $shortcut_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessageSchedule $schedule,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessRecipients $recipients,
        public bool $offline_only = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut_id: (int) ($data['shortcut_id'] ?? 0),
            schedule: Hydrator::object($data['schedule'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessageSchedule::class),
            recipients: Hydrator::object($data['recipients'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessRecipients::class),
            offline_only: (bool) ($data['offline_only'] ?? false),
        );
    }
}
