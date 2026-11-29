<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Top peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeer.html
 *
 * @param Type\Peer $peer Peer
 * @param float $rating Rating as computed in [top peer rating
 *     »](https://core.telegram.org/api/top-rating)
 */
final readonly class TopPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeer
{
    use ConstructorTrait;

    public const TL = 'topPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public float $rating,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            rating: (float) ($data['rating'] ?? 0),
        );
    }
}
