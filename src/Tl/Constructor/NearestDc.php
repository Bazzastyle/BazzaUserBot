<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Nearest data center, according to geo-ip.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/nearestDc.html
 *
 * @param string $country Country code determined by geo-ip
 * @param int $this_dc Number of current data center
 * @param int $nearest_dc Number of nearest data center
 */
final readonly class NearestDc implements \Bazzastyle\BazzaUserBot\Tl\Type\NearestDc
{
    use ConstructorTrait;

    public const TL = 'nearestDc';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $country,
        public int $this_dc,
        public int $nearest_dc,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            country: (string) ($data['country'] ?? ''),
            this_dc: (int) ($data['this_dc'] ?? 0),
            nearest_dc: (int) ($data['nearest_dc'] ?? 0),
        );
    }
}
