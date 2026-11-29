<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about one or more peers that the we (the user) shared with the bot after clicking
 *     on a keyboardButtonRequestPeer button (service message sent by the user).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionRequestedPeer.html
 *
 * @param int $button_id `button_id` contained in the
 *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
 * @param list<Type\Peer> $peers The shared peers
 */
final readonly class MessageActionRequestedPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionRequestedPeer';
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
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
        );
    }
}
