<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An ended group call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallDiscarded.html
 *
 * @param int $id Group call ID
 * @param int $access_hash Group call access hash
 * @param int $duration Group call duration
 */
final readonly class GroupCallDiscarded implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCall
{
    use ConstructorTrait;

    public const TL = 'groupCallDiscarded';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $duration,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            duration: (int) ($data['duration'] ?? 0),
        );
    }
}
