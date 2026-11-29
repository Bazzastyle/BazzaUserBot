<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogPeer.html
 *
 * @param Type\Peer $peer Peer
 */
final readonly class DialogPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer
{
    use ConstructorTrait;

    public const TL = 'dialogPeer';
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
