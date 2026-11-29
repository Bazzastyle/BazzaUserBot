<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The Time-To-Live of messages in this chat was changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetMessagesTTL.html
 *
 * @param int $period New Time-To-Live of all messages sent in this chat; if 0, autodeletion was
 *     disabled.
 * @param int|null $auto_setting_from If set, the chat TTL setting was set not due to a manual
 *     change by one of participants, but automatically because one
 *     of the participants has the [default TTL settings enabled
 *     »](https://docs.madelineproto.xyz/API_docs/methods/messages.setDefaultHistoryTTL.html).
 *     For example, when a user writes to us for the first time and
 *     we have set a default messages TTL of 1 week, this service
 *     message (with `auto_setting_from=our_userid`) will be emitted
 *     before our first message.
 */
final readonly class MessageActionSetMessagesTTL implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSetMessagesTTL';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $period,
        public ?int $auto_setting_from = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: (int) ($data['period'] ?? 0),
            auto_setting_from: isset($data['auto_setting_from']) ? (int) $data['auto_setting_from'] : null,
        );
    }
}
