<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * All peers in a peer folder
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputDialogPeerFolder.html
 *
 * @param int $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 */
final readonly class InputDialogPeerFolder implements \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer
{
    use ConstructorTrait;

    public const TL = 'inputDialogPeerFolder';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $folder_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            folder_id: (int) ($data['folder_id'] ?? 0),
        );
    }
}
