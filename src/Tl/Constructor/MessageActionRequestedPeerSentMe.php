<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about one or more peers that the a user shared with the me (the bot) after clicking
 *     on a keyboardButtonRequestPeer button (service message received by the bot).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionRequestedPeerSentMe.html
 *
 * @param int $button_id `button_id` contained in the
 *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
 * @param list<Type\RequestedPeer> $peers Info about the shared peers.
 */
final readonly class MessageActionRequestedPeerSentMe implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionRequestedPeerSentMe';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $button_id,
        public array $peers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            button_id: (int) ($data['button_id'] ?? 0),
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\RequestedPeer::class),
        );
    }
}
