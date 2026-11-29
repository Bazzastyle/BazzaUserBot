<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor, non-existent message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEmpty.html
 *
 * @param int $id Message identifier
 * @param Type\Peer|null $peer_id Peer ID, the chat where this message was sent
 */
final readonly class MessageEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Message
{
    use ConstructorTrait;

    public const TL = 'messageEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            peer_id: isset($data['peer_id']) ? Hydrator::object($data['peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
