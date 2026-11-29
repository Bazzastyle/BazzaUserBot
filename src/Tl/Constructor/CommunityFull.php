<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communityFull attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communityFull.html
 *
 * @param int $id
 * @param string $about
 * @param Type\Photo $chat_photo
 * @param list<Type\CommunityPeer> $linked_peers
 * @param Type\PeerNotifySettings|null $notify_settings
 * @param int|null $admins_count
 * @param int|null $kicked_count
 * @param int|null $peer_link_requests_pending
 */
final readonly class CommunityFull implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatFull
{
    use ConstructorTrait;

    public const TL = 'communityFull';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public string $about,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $chat_photo,
        public array $linked_peers,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings = null,
        public ?int $admins_count = null,
        public ?int $kicked_count = null,
        public ?int $peer_link_requests_pending = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            about: (string) ($data['about'] ?? ''),
            chat_photo: Hydrator::object($data['chat_photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            linked_peers: Hydrator::list($data['linked_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\CommunityPeer::class),
            notify_settings: isset($data['notify_settings']) ? Hydrator::object($data['notify_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class) : null,
            admins_count: isset($data['admins_count']) ? (int) $data['admins_count'] : null,
            kicked_count: isset($data['kicked_count']) ? (int) $data['kicked_count'] : null,
            peer_link_requests_pending: isset($data['peer_link_requests_pending']) ? (int) $data['peer_link_requests_pending'] : null,
        );
    }
}
