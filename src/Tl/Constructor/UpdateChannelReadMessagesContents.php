<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified channel/supergroup messages were read (emitted specifically for messages like voice
 *     messages or video, only once the media is watched and marked as read using
 *     channels.readMessageContents)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelReadMessagesContents.html
 *
 * @param int $channel_id [Channel/supergroup](https://core.telegram.org/api/channel) ID
 * @param list<int> $messages IDs of messages that were read
 * @param int|null $top_msg_id [Forum topic ID](https://core.telegram.org/api/forum#forum-topics).
 * @param Type\Peer|null $saved_peer_id If set, the messages were read within the specified
 *     [monoforum topic
 *     »](https://core.telegram.org/api/monoforum).
 */
final readonly class UpdateChannelReadMessagesContents implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelReadMessagesContents';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public array $messages,
        public ?int $top_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
