<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a Telegram Star transaction with another peer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTransactionPeer.html
 *
 * @param Type\Peer $peer The peer.
 */
final readonly class StarsTransactionPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'starsTransactionPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
        );
    }
}
