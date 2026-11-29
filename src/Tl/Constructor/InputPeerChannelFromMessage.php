<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a min channel that was seen in a certain message of a certain chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerChannelFromMessage.html
 *
 * @param Type\InputPeer $peer The chat where the channel's message was seen
 * @param int $msg_id The message ID
 * @param int $channel_id The identifier of the channel that was seen
 */
final readonly class InputPeerChannelFromMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer
{
    use ConstructorTrait;

    public const TL = 'inputPeerChannelFromMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $msg_id,
        public int $channel_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            channel_id: (int) ($data['channel_id'] ?? 0),
        );
    }
}
