<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Top peer category
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/topPeerCategoryPeers.html
 *
 * @param Type\TopPeerCategory $category Top peer category of peers
 * @param int $count Count of peers
 * @param list<Type\TopPeer> $peers Peers
 */
final readonly class TopPeerCategoryPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategoryPeers
{
    use ConstructorTrait;

    public const TL = 'topPeerCategoryPeers';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory $category,
        public int $count,
        public array $peers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            category: Hydrator::object($data['category'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory::class),
            count: (int) ($data['count'] ?? 0),
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TopPeer::class),
        );
    }
}
