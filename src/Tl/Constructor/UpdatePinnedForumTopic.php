<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updatePinnedForumTopic attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePinnedForumTopic.html
 *
 * @param Type\Peer $peer
 * @param int $topic_id
 * @param bool $pinned
 */
final readonly class UpdatePinnedForumTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePinnedForumTopic';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $topic_id,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            topic_id: (int) ($data['topic_id'] ?? 0),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
