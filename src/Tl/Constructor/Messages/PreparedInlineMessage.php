<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a prepared inline message received via a bot's mini app, that can be sent to some
 *     chats »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.preparedInlineMessage.html
 *
 * @param int $query_id The `query_id` to pass to
 *     [messages.sendInlineBotResult](https://docs.madelineproto.xyz/API_docs/methods/messages.sendInlineBotResult.html)
 * @param Type\BotInlineResult $result The contents of the message, to be shown in a preview
 * @param list<Type\InlineQueryPeerType> $peer_types Types of chats where this message can be sent
 * @param int $cache_time Caching validity of the results
 * @param list<Type\User> $users Users mentioned in the results
 */
final readonly class PreparedInlineMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PreparedInlineMessage
{
    use ConstructorTrait;

    public const TL = 'messages.preparedInlineMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineResult $result,
        public array $peer_types,
        public int $cache_time,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            result: Hydrator::object($data['result'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineResult::class),
            peer_types: Hydrator::list($data['peer_types'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InlineQueryPeerType::class),
            cache_time: (int) ($data['cache_time'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
