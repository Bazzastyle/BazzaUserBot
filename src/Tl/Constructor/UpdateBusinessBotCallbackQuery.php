<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A callback button sent via a business connection was pressed, and the button data was sent to the
 *     bot that created the button.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBusinessBotCallbackQuery.html
 *
 * @param int $query_id Query ID
 * @param int $user_id ID of the user that pressed the button
 * @param string $connection_id [Business connection
 *     ID](https://core.telegram.org/api/bots/connected-business-bots)
 * @param Type\Message $message Message that contains the keyboard (also contains info about the
 *     chat where the message was sent).
 * @param int $chat_instance Global identifier, uniquely corresponding to the chat to which the
 *     message with the callback button was sent. Useful for high scores in
 *     games.
 * @param Type\Message|null $reply_to_message The message that `message` is replying to.
 * @param string|null $data Callback data
 */
final readonly class UpdateBusinessBotCallbackQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBusinessBotCallbackQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public string $connection_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public int $chat_instance,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Message $reply_to_message = null,
        public ?string $data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            connection_id: (string) ($data['connection_id'] ?? ''),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chat_instance: (int) ($data['chat_instance'] ?? 0),
            reply_to_message: isset($data['reply_to_message']) ? Hydrator::object($data['reply_to_message'], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class) : null,
            data: isset($data['data']) ? (string) $data['data'] : null,
        );
    }
}
