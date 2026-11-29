<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a min user that was seen in a certain message of a certain chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerUserFromMessage.html
 *
 * @param Type\InputPeer $peer The chat where the user was seen
 * @param int $msg_id The message ID
 * @param int $user_id The identifier of the user that was seen
 */
final readonly class InputPeerUserFromMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer
{
    use ConstructorTrait;

    public const TL = 'inputPeerUserFromMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $msg_id,
        public int $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
        );
    }
}
