<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This channel statistics graph must be generated asynchronously using stats.loadAsyncGraph to
 *     reduce server load
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGraphAsync.html
 *
 * @param string $token Token to use for fetching the async graph
 */
final readonly class StatsGraphAsync implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph
{
    use ConstructorTrait;

    public const TL = 'statsGraphAsync';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
        );
    }
}
