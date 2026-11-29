<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a prepared inline message saved by a bot, to be sent to the user via a web app »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.botPreparedInlineMessage.html
 *
 * @param string $id The ID of the saved message, to be passed to the `id` field of the
 *     [web_app_send_prepared_message event
 *     »](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
 * @param int $expire_date Expiration date of the message
 */
final readonly class BotPreparedInlineMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotPreparedInlineMessage
{
    use ConstructorTrait;

    public const TL = 'messages.botPreparedInlineMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public int $expire_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            expire_date: (int) ($data['expire_date'] ?? 0),
        );
    }
}
