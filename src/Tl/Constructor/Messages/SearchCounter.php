<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates how many results would be found by a messages.search call with the same parameters
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.searchCounter.html
 *
 * @param Type\MessagesFilter $filter Provided message filter
 * @param int $count Number of results that were found server-side
 * @param bool $inexact If set, the results may be inexact
 */
final readonly class SearchCounter implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchCounter
{
    use ConstructorTrait;

    public const TL = 'messages.searchCounter';
    public const FLAG_TRUE = ['inexact'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter $filter,
        public int $count,
        public bool $inexact = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter: Hydrator::object($data['filter'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter::class),
            count: (int) ($data['count'] ?? 0),
            inexact: (bool) ($data['inexact'] ?? false),
        );
    }
}
