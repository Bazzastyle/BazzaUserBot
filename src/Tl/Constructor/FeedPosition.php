<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feedPosition attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feedPosition.html
 *
 * @param int $date
 * @param Type\Peer $peer
 * @param int $id
 */
final readonly class FeedPosition implements \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition
{
    use ConstructorTrait;

    public const TL = 'feedPosition';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            id: (int) ($data['id'] ?? 0),
        );
    }
}
