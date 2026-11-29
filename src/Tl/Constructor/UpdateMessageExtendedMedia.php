<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You bought a paid media »: this update contains the revealed media.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessageExtendedMedia.html
 *
 * @param Type\Peer $peer Peer where the paid media was posted
 * @param int $msg_id ID of the message containing the paid media
 * @param list<Type\MessageExtendedMedia> $extended_media Revealed media, contains only
 *     [messageExtendedMedia](https://docs.madelineproto.xyz/API_docs/constructors/messageExtendedMedia.html)
 *     constructors.
 */
final readonly class UpdateMessageExtendedMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessageExtendedMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
        public array $extended_media,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
            extended_media: Hydrator::list($data['extended_media'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia::class),
        );
    }
}
