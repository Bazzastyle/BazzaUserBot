<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of peers near you was updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePeerLocated.html
 *
 * @param list<Type\PeerLocated> $peers Geolocated peer list update
 */
final readonly class UpdatePeerLocated implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePeerLocated';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $peers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PeerLocated::class),
        );
    }
}
