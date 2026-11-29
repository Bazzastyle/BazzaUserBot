<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user is typing in a supergroup, channel or message thread
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelUserTyping.html
 *
 * @param int $channel_id Channel ID
 * @param Type\Peer $from_id The peer that is typing
 * @param Type\SendMessageAction $action Whether the user is typing, sending a media or doing
 *     something else
 * @param int|null $top_msg_id [Thread ID](https://core.telegram.org/api/threads)
 */
final readonly class UpdateChannelUserTyping implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelUserTyping';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction $action,
        public ?int $top_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction::class),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
        );
    }
}
