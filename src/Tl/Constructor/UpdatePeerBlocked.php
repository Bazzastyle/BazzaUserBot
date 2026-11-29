<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * We blocked a peer, see here » for more info on blocklists.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePeerBlocked.html
 *
 * @param Type\Peer $peer_id The (un)blocked peer
 * @param bool $blocked Whether the peer was blocked or unblocked
 * @param bool $blocked_my_stories_from Whether the peer was added/removed to/from the story
 *     blocklist; if not set, this update affects the main
 *     blocklist, see [here
 *     »](https://core.telegram.org/api/block) for more info.
 */
final readonly class UpdatePeerBlocked implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePeerBlocked';
    public const FLAG_TRUE = ['blocked', 'blocked_my_stories_from'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public bool $blocked = false,
        public bool $blocked_my_stories_from = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            blocked: (bool) ($data['blocked'] ?? false),
            blocked_my_stories_from: (bool) ($data['blocked_my_stories_from'] ?? false),
        );
    }
}
