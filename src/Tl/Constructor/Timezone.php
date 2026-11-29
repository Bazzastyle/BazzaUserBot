<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Timezone information.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/timezone.html
 *
 * @param string $id Unique timezone ID.
 * @param string $name Human-readable and localized timezone name.
 * @param int $utc_offset UTC offset in seconds, which may be displayed in hh:mm format by the
 *     client together with the human-readable name (i.e. `$name UTC -01:00`).
 */
final readonly class Timezone implements \Bazzastyle\BazzaUserBot\Tl\Type\Timezone
{
    use ConstructorTrait;

    public const TL = 'timezone';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $name,
        public int $utc_offset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            utc_offset: (int) ($data['utc_offset'] ?? 0),
        );
    }
}
