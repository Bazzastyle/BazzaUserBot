<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer in a folder
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFolderPeer.html
 *
 * @param Type\InputPeer $peer Peer
 * @param int $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 */
final readonly class InputFolderPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFolderPeer
{
    use ConstructorTrait;

    public const TL = 'inputFolderPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $folder_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            folder_id: (int) ($data['folder_id'] ?? 0),
        );
    }
}
