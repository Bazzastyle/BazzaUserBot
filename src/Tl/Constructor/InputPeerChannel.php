<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a channel for further interaction.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerChannel.html
 *
 * @param int $channel_id Channel identifier
 * @param int $access_hash **access_hash** value from the
 *     [channel](https://docs.madelineproto.xyz/API_docs/constructors/channel.html)
 *     constructor
 */
final readonly class InputPeerChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer
{
    use ConstructorTrait;

    public const TL = 'inputPeerChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
