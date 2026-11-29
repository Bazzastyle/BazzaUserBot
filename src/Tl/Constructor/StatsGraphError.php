<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An error occurred while generating the statistics graph
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGraphError.html
 *
 * @param string $error The error
 */
final readonly class StatsGraphError implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph
{
    use ConstructorTrait;

    public const TL = 'statsGraphError';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $error,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            error: (string) ($data['error'] ?? ''),
        );
    }
}
