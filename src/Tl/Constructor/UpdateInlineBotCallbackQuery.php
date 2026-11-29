<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This notification is received by bots when a button is pressed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateInlineBotCallbackQuery.html
 *
 * @param int $query_id Query ID
 * @param int $user_id ID of the user that pressed the button
 * @param Type\InputBotInlineMessageID $msg_id ID of the inline message with the button
 * @param int $chat_instance Global identifier, uniquely corresponding to the chat to which the
 *     message with the callback button was sent. Useful for high scores in
 *     games.
 * @param string|null $data Data associated with the callback button. Be aware that a bad client can
 *     send arbitrary data in this field.
 * @param string|null $game_short_name Short name of a Game to be returned, serves as the unique
 *     identifier for the game
 */
final readonly class UpdateInlineBotCallbackQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateInlineBotCallbackQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID $msg_id,
        public int $chat_instance,
        public ?string $data = null,
        public ?string $game_short_name = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            msg_id: Hydrator::object($data['msg_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID::class),
            chat_instance: (int) ($data['chat_instance'] ?? 0),
            data: isset($data['data']) ? (string) $data['data'] : null,
            game_short_name: isset($data['game_short_name']) ? (string) $data['game_short_name'] : null,
        );
    }
}
