<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerChat.html
 *
 * @param int $chat_id Group identifier
 */
final readonly class PeerChat implements \Bazzastyle\BazzaUserBot\Tl\Type\Peer
{
    use ConstructorTrait;

    public const TL = 'peerChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
        );
    }
}
