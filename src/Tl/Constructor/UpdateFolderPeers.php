<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The peer list of a peer folder was updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateFolderPeers.html
 *
 * @param list<Type\FolderPeer> $folder_peers New peer list
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 */
final readonly class UpdateFolderPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateFolderPeers';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $folder_peers,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            folder_peers: Hydrator::list($data['folder_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\FolderPeer::class),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
