<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about a message in a specific position
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/searchResultPosition.html
 *
 * @param int $msg_id Message ID
 * @param int $date When was the message sent
 * @param int $offset 0-based message position in the full list of suitable messages
 */
final readonly class SearchResultPosition implements \Bazzastyle\BazzaUserBot\Tl\Type\SearchResultsPosition
{
    use ConstructorTrait;

    public const TL = 'searchResultPosition';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $msg_id,
        public int $date,
        public int $offset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_id: (int) ($data['msg_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            offset: (int) ($data['offset'] ?? 0),
        );
    }
}
