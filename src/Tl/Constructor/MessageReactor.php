<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a user in the paid Star reactions leaderboard for a message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReactor.html
 *
 * @param int $count The number of sent Telegram Stars.
 * @param bool $top If set, the reactor is one of the most active reactors; may be unset if the
 *     reactor is the current user.
 * @param bool $my If set, this reactor is the current user.
 * @param bool $anonymous If set, the reactor is anonymous.
 * @param Type\Peer|null $peer_id Identifier of the peer that reacted: may be unset for anonymous
 *     reactors different from the current user (i.e. if the current user
 *     sent an anonymous reaction `anonymous` will be set but this field
 *     will also be set).
 */
final readonly class MessageReactor implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactor
{
    use ConstructorTrait;

    public const TL = 'messageReactor';
    public const FLAG_TRUE = ['top', 'my', 'anonymous'];

    public function __construct(
        public int $count,
        public bool $top = false,
        public bool $my = false,
        public bool $anonymous = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            top: (bool) ($data['top'] ?? false),
            my: (bool) ($data['my'] ?? false),
            anonymous: (bool) ($data['anonymous'] ?? false),
            peer_id: isset($data['peer_id']) ? Hydrator::object($data['peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
