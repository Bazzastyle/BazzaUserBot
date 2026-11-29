<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Business greeting, automatically sent to new users writing to us in private
 *     for the first time, or after a certain inactivity period.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessGreetingMessage.html
 *
 * @param int $shortcut_id ID of a [quick reply shorcut, containing the greeting messages to send,
 *     see here » for more
 *     info](https://core.telegram.org/api/business#quick-reply-shortcuts).
 * @param Type\BusinessRecipients $recipients Allowed recipients for the greeting messages.
 * @param int $no_activity_days The number of days after which a private chat will be considered as
 *     inactive; currently, must be one of 7, 14, 21, or 28.
 */
final readonly class BusinessGreetingMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessGreetingMessage
{
    use ConstructorTrait;

    public const TL = 'businessGreetingMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $shortcut_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BusinessRecipients $recipients,
        public int $no_activity_days,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut_id: (int) ($data['shortcut_id'] ?? 0),
            recipients: Hydrator::object($data['recipients'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BusinessRecipients::class),
            no_activity_days: (int) ($data['no_activity_days'] ?? 0),
        );
    }
}
