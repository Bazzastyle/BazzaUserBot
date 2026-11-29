<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * URL with chat statistics
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsURL.html
 *
 * @param string $url Chat statistics
 */
final readonly class StatsURL implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsURL
{
    use ConstructorTrait;

    public const TL = 'statsURL';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
