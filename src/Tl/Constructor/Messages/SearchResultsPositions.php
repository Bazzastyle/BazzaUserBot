<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about sparse positions of messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.searchResultsPositions.html
 *
 * @param int $count Total number of found messages
 * @param list<Type\SearchResultsPosition> $positions List of message positions
 */
final readonly class SearchResultsPositions implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsPositions
{
    use ConstructorTrait;

    public const TL = 'messages.searchResultsPositions';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $positions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            positions: Hydrator::list($data['positions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SearchResultsPosition::class),
        );
    }
}
