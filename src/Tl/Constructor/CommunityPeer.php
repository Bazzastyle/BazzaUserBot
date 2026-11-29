<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communityPeer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communityPeer.html
 *
 * @param Type\Peer $peer
 * @param bool $can_view_history
 * @param bool|null $visible
 */
final readonly class CommunityPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\CommunityPeer
{
    use ConstructorTrait;

    public const TL = 'communityPeer';
    public const FLAG_TRUE = ['can_view_history'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public bool $can_view_history = false,
        public ?bool $visible = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            can_view_history: (bool) ($data['can_view_history'] ?? false),
            visible: isset($data['visible']) ? (bool) $data['visible'] : null,
        );
    }
}
