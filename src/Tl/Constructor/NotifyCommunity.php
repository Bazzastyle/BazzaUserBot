<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * notifyCommunity attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/notifyCommunity.html
 *
 * @param int $community_id
 */
final readonly class NotifyCommunity implements \Bazzastyle\BazzaUserBot\Tl\Type\NotifyPeer
{
    use ConstructorTrait;

    public const TL = 'notifyCommunity';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $community_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            community_id: (int) ($data['community_id'] ?? 0),
        );
    }
}
