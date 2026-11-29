<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Communities;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communities.peerLinkRequests attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communities.peerLinkRequests.html
 *
 * @param int $total_count
 * @param list<Type\CommunityPeerRequest> $requests
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param string|null $next_offset
 */
final readonly class PeerLinkRequests implements \Bazzastyle\BazzaUserBot\Tl\Type\Communities\PeerLinkRequests
{
    use ConstructorTrait;

    public const TL = 'communities.peerLinkRequests';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $total_count,
        public array $requests,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            total_count: (int) ($data['total_count'] ?? 0),
            requests: Hydrator::list($data['requests'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\CommunityPeerRequest::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
