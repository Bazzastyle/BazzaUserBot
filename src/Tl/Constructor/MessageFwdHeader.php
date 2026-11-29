<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a forwarded message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageFwdHeader.html
 *
 * @param int $date When was the message originally sent
 * @param bool $imported Whether this message was [imported from a foreign chat service, click here
 *     for more info »](https://core.telegram.org/api/import)
 * @param bool $saved_out Only for messages forwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages), set if the original
 *     message was outgoing (though the message may have been originally outgoing
 *     even if this flag is not set, if `from_id` points to the current user).
 * @param Type\Peer|null $from_id The ID of the user that originally sent the message
 * @param string|null $from_name The name of the user that originally sent the message
 * @param int|null $channel_post ID of the channel message that was forwarded
 * @param string|null $post_author For channels and if signatures are enabled, author of the channel
 *     message
 * @param Type\Peer|null $saved_from_peer Only for messages forwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages),
 *     contains the dialog where the message was originally sent.
 * @param int|null $saved_from_msg_id Only for messages forwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages), contains
 *     the original ID of the message in `saved_from_peer`.
 * @param Type\Peer|null $saved_from_id Only for forwarded messages reforwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages), contains
 *     the sender of the original message (i.e. if user A sends a
 *     message, then user B forwards it somewhere, then user C
 *     saves it to saved messages, this field will contain the ID
 *     of user B and `from_id` will contain the ID of user A).
 * @param string|null $saved_from_name Only for forwarded messages from users with forward privacy
 *     enabled, sent by users with forward privacy enabled,
 *     reforwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages), contains
 *     the sender of the original message (i.e. if user A (fwd
 *     privacy enabled) sends a message, then user B (fwd privacy
 *     enabled) forwards it somewhere, then user C saves it to saved
 *     messages, this field will contain the name of user B and
 *     `from_name` will contain the name of user A).
 * @param int|null $saved_date Only for forwarded messages reforwarded to [saved messages
 *     »](https://core.telegram.org/api/saved-messages), indicates when was
 *     the original message sent (i.e. if user A sends a message @ unixtime
 *     1, then user B forwards it somewhere @ unixtime 2, then user C saves
 *     it to saved messages @ unixtime 3, this field will contain 2, `date`
 *     will contain 1 and the `date` of the containing
 *     [message](https://docs.madelineproto.xyz/API_docs/constructors/message.html)
 *     will contain 3).
 * @param string|null $psa_type PSA type
 */
final readonly class MessageFwdHeader implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader
{
    use ConstructorTrait;

    public const TL = 'messageFwdHeader';
    public const FLAG_TRUE = ['imported', 'saved_out'];

    public function __construct(
        public int $date,
        public bool $imported = false,
        public bool $saved_out = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?string $from_name = null,
        public ?int $channel_post = null,
        public ?string $post_author = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_from_peer = null,
        public ?int $saved_from_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_from_id = null,
        public ?string $saved_from_name = null,
        public ?int $saved_date = null,
        public ?string $psa_type = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            imported: (bool) ($data['imported'] ?? false),
            saved_out: (bool) ($data['saved_out'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            from_name: isset($data['from_name']) ? (string) $data['from_name'] : null,
            channel_post: isset($data['channel_post']) ? (int) $data['channel_post'] : null,
            post_author: isset($data['post_author']) ? (string) $data['post_author'] : null,
            saved_from_peer: isset($data['saved_from_peer']) ? Hydrator::object($data['saved_from_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            saved_from_msg_id: isset($data['saved_from_msg_id']) ? (int) $data['saved_from_msg_id'] : null,
            saved_from_id: isset($data['saved_from_id']) ? Hydrator::object($data['saved_from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            saved_from_name: isset($data['saved_from_name']) ? (string) $data['saved_from_name'] : null,
            saved_date: isset($data['saved_date']) ? (int) $data['saved_date'] : null,
            psa_type: isset($data['psa_type']) ? (string) $data['psa_type'] : null,
        );
    }
}
