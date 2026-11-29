<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the comment section of a channel post, a simple message thread, a forum topic, or a
 *     direct messages topic (all features ultimately based on message threads).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReplies.html
 *
 * @param int $replies Contains the total number of replies in this thread or comment section.
 * @param int $replies_pts [PTS](https://core.telegram.org/api/updates) of the message that started
 *     this thread.
 * @param bool $comments Whether this constructor contains information about the [comment section of
 *     a channel post, or a simple message
 *     thread](https://core.telegram.org/api/threads)
 * @param list<Type\Peer>|null $recent_repliers For channel post comments, contains information
 *     about the last few comment posters for a specific
 *     thread, to show a small list of commenter profile
 *     pictures in client previews.
 * @param int|null $channel_id For channel post comments, contains the ID of the associated
 *     [discussion supergroup](https://core.telegram.org/api/discussion)
 * @param int|null $max_id ID of the latest message in this thread or comment section.
 * @param int|null $read_max_id Contains the ID of the latest read message in this thread or comment
 *     section.
 */
final readonly class MessageReplies implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplies
{
    use ConstructorTrait;

    public const TL = 'messageReplies';
    public const FLAG_TRUE = ['comments'];

    public function __construct(
        public int $replies,
        public int $replies_pts,
        public bool $comments = false,
        public ?array $recent_repliers = null,
        public ?int $channel_id = null,
        public ?int $max_id = null,
        public ?int $read_max_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            replies: (int) ($data['replies'] ?? 0),
            replies_pts: (int) ($data['replies_pts'] ?? 0),
            comments: (bool) ($data['comments'] ?? false),
            recent_repliers: isset($data['recent_repliers']) ? Hydrator::list($data['recent_repliers'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            channel_id: isset($data['channel_id']) ? (int) $data['channel_id'] : null,
            max_id: isset($data['max_id']) ? (int) $data['max_id'] : null,
            read_max_id: isset($data['read_max_id']) ? (int) $data['read_max_id'] : null,
        );
    }
}
