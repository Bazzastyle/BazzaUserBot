<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Location of profile photo of channel/group/supergroup/user
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerPhotoFileLocation.html
 *
 * @param Type\InputPeer $peer The peer whose profile picture should be downloaded
 * @param int $photo_id Photo ID
 * @param bool $big Whether to download the high-quality version of the picture
 */
final readonly class InputPeerPhotoFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputPeerPhotoFileLocation';
    public const FLAG_TRUE = ['big'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $photo_id,
        public bool $big = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            photo_id: (int) ($data['photo_id'] ?? 0),
            big: (bool) ($data['big'] ?? false),
        );
    }
}
