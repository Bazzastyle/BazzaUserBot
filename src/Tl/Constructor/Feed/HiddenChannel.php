<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.hiddenChannel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.hiddenChannel.html
 *
 * @param Type\Peer $peer
 * @param int $hidden_at
 */
final readonly class HiddenChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\HiddenChannel
{
    use ConstructorTrait;

    public const TL = 'feed.hiddenChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $hidden_at,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            hidden_at: (int) ($data['hidden_at'] ?? 0),
        );
    }
}
