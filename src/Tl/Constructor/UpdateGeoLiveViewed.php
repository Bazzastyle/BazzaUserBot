<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Live geoposition message was viewed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGeoLiveViewed.html
 *
 * @param Type\Peer $peer The user that viewed the live geoposition
 * @param int $msg_id Message ID of geoposition message
 */
final readonly class UpdateGeoLiveViewed implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGeoLiveViewed';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
