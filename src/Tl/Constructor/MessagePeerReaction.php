<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How a certain peer reacted to the message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messagePeerReaction.html
 *
 * @param Type\Peer $peer_id Peer that reacted to the message
 * @param int $date When was this reaction added
 * @param Type\Reaction $reaction Reaction emoji
 * @param bool $big Whether the specified [message reaction
 *     »](https://core.telegram.org/api/reactions) should elicit a bigger and longer
 *     reaction
 * @param bool $unread Whether the reaction wasn't yet marked as read by the current user
 * @param bool $my Starting from layer 159,
 *     [messages.sendReaction](https://docs.madelineproto.xyz/API_docs/methods/messages.sendReaction.html)
 *     will send reactions from the peer (user or channel) specified using
 *     [messages.saveDefaultSendAs](https://docs.madelineproto.xyz/API_docs/methods/messages.saveDefaultSendAs.html).
 *     If set, this flag indicates that this reaction was sent by us, even if the `peer`
 *     doesn't point to the current account.
 */
final readonly class MessagePeerReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagePeerReaction
{
    use ConstructorTrait;

    public const TL = 'messagePeerReaction';
    public const FLAG_TRUE = ['big', 'unread', 'my'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
        public bool $big = false,
        public bool $unread = false,
        public bool $my = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            big: (bool) ($data['big'] ?? false),
            unread: (bool) ($data['unread'] ?? false),
            my: (bool) ($data['my'] ?? false),
        );
    }
}
