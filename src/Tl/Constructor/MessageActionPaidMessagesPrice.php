<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The price of paid messages » in this chat was changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaidMessagesPrice.html
 *
 * @param int $stars The new price in [Telegram Stars](https://core.telegram.org/api/stars), can be
 *     `0` if messages are now free.
 * @param bool $broadcast_messages_allowed Can only be set for channels, if set indicates that
 *     [direct messages were enabled
 *     »](https://core.telegram.org/api/monoforum), otherwise
 *     indicates that direct messages were disabled; the price
 *     of paid messages is related to the price of direct
 *     messages (aka those sent to the associated
 *     [monoforum](https://core.telegram.org/api/monoforum)).
 */
final readonly class MessageActionPaidMessagesPrice implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPaidMessagesPrice';
    public const FLAG_TRUE = ['broadcast_messages_allowed'];

    public function __construct(
        public int $stars,
        public bool $broadcast_messages_allowed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            broadcast_messages_allowed: (bool) ($data['broadcast_messages_allowed'] ?? false),
        );
    }
}
