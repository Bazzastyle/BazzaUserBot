<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a service message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageService.html
 *
 * @param int $id Message ID
 * @param Type\Peer $peer_id Sender of service message
 * @param int $date Message date
 * @param Type\MessageAction $action Event connected with the service message
 * @param bool $out Whether the message is outgoing
 * @param bool $mentioned Whether we were mentioned in the message
 * @param bool $media_unread Whether the message contains unread media
 * @param bool $reactions_are_possible Whether you can [react to this message
 *     »](https://core.telegram.org/api/reactions).
 * @param bool $silent Whether the message is silent
 * @param bool $post Whether it's a channel post
 * @param bool $legacy This is a legacy message: it has to be refetched with the new layer
 * @param Type\Peer|null $from_id ID of the sender of this message
 * @param Type\Peer|null $saved_peer_id Will only be set for service messages within a [monoforum
 *     topic »](https://core.telegram.org/api/monoforum): `peer`
 *     will be equal to the ID of the monoforum and the
 *     `saved_peer_id` flag will be set to the ID of a topic.
 * @param Type\MessageReplyHeader|null $reply_to Reply (thread) information
 * @param Type\MessageReactions|null $reactions [Reactions
 *     »](https://core.telegram.org/api/reactions).
 * @param int|null $ttl_period Time To Live of the message, once message.date+message.ttl_period ===
 *     time(), the message will be deleted on the server, and must be
 *     deleted locally as well.
 */
final readonly class MessageService implements \Bazzastyle\BazzaUserBot\Tl\Type\Message
{
    use ConstructorTrait;

    public const TL = 'messageService';
    public const FLAG_TRUE = ['out', 'mentioned', 'media_unread', 'reactions_are_possible', 'silent', 'post', 'legacy'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction $action,
        public bool $out = false,
        public bool $mentioned = false,
        public bool $media_unread = false,
        public bool $reactions_are_possible = false,
        public bool $silent = false,
        public bool $post = false,
        public bool $legacy = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader $reply_to = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions $reactions = null,
        public ?int $ttl_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction::class),
            out: (bool) ($data['out'] ?? false),
            mentioned: (bool) ($data['mentioned'] ?? false),
            media_unread: (bool) ($data['media_unread'] ?? false),
            reactions_are_possible: (bool) ($data['reactions_are_possible'] ?? false),
            silent: (bool) ($data['silent'] ?? false),
            post: (bool) ($data['post'] ?? false),
            legacy: (bool) ($data['legacy'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            reply_to: isset($data['reply_to']) ? Hydrator::object($data['reply_to'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader::class) : null,
            reactions: isset($data['reactions']) ? Hydrator::object($data['reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
        );
    }
}
