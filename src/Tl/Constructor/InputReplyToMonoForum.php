<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to send messages to a monoforum topic.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputReplyToMonoForum.html
 *
 * @param Type\InputPeer $monoforum_peer_id The topic ID.
 */
final readonly class InputReplyToMonoForum implements \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo
{
    use ConstructorTrait;

    public const TL = 'inputReplyToMonoForum';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $monoforum_peer_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            monoforum_peer_id: Hydrator::object($data['monoforum_peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
        );
    }
}
