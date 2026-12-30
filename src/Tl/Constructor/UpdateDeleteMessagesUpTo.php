<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateDeleteMessagesUpTo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteMessagesUpTo.html
 *
 * @param Type\Peer $peer
 * @param int $max_id
 * @param int $pts
 * @param int $pts_count
 * @param int|null $top_msg_id
 */
final readonly class UpdateDeleteMessagesUpTo implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteMessagesUpTo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $max_id,
        public int $pts,
        public int $pts_count,
        public ?int $top_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            max_id: (int) ($data['max_id'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
        );
    }
}
