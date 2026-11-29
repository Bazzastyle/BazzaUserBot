<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stories associated to a peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerStories.html
 *
 * @param Type\Peer $peer The peer
 * @param list<Type\StoryItem> $stories Stories
 * @param int|null $max_read_id If set, contains the ID of the maximum read story
 */
final readonly class PeerStories implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories
{
    use ConstructorTrait;

    public const TL = 'peerStories';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $stories,
        public ?int $max_read_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            stories: Hydrator::list($data['stories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class),
            max_read_id: isset($data['max_read_id']) ? (int) $data['max_read_id'] : null,
        );
    }
}
