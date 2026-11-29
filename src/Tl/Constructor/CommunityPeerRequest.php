<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communityPeerRequest attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communityPeerRequest.html
 *
 * @param Type\Peer $peer
 * @param int $requested_by
 * @param int $date
 * @param bool $visible
 */
final readonly class CommunityPeerRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\CommunityPeerRequest
{
    use ConstructorTrait;

    public const TL = 'communityPeerRequest';
    public const FLAG_TRUE = ['visible'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $requested_by,
        public int $date,
        public bool $visible = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            requested_by: (int) ($data['requested_by'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            visible: (bool) ($data['visible'] ?? false),
        );
    }
}
