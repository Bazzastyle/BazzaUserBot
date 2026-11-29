<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Dialog in folder
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogFolder.html
 *
 * @param Type\Folder $folder The folder
 * @param Type\Peer $peer Peer in folder
 * @param int $top_message Latest message ID of dialog
 * @param int $unread_muted_peers_count Number of unread muted peers in folder
 * @param int $unread_unmuted_peers_count Number of unread unmuted peers in folder
 * @param int $unread_muted_messages_count Number of unread messages from muted peers in folder
 * @param int $unread_unmuted_messages_count Number of unread messages from unmuted peers in folder
 * @param bool $pinned Is this folder pinned
 */
final readonly class DialogFolder implements \Bazzastyle\BazzaUserBot\Tl\Type\Dialog
{
    use ConstructorTrait;

    public const TL = 'dialogFolder';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Folder $folder,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $top_message,
        public int $unread_muted_peers_count,
        public int $unread_unmuted_peers_count,
        public int $unread_muted_messages_count,
        public int $unread_unmuted_messages_count,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            folder: Hydrator::object($data['folder'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Folder::class),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            top_message: (int) ($data['top_message'] ?? 0),
            unread_muted_peers_count: (int) ($data['unread_muted_peers_count'] ?? 0),
            unread_unmuted_peers_count: (int) ($data['unread_unmuted_peers_count'] ?? 0),
            unread_muted_messages_count: (int) ($data['unread_muted_messages_count'] ?? 0),
            unread_unmuted_messages_count: (int) ($data['unread_unmuted_messages_count'] ?? 0),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
