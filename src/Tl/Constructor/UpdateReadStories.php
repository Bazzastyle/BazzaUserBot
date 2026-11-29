<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stories of a specific peer were marked as read.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadStories.html
 *
 * @param Type\Peer $peer The peer
 * @param int $max_id ID of the last story that was marked as read
 */
final readonly class UpdateReadStories implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadStories';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $max_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            max_id: (int) ($data['max_id'] ?? 0),
        );
    }
}
