<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * transcriptionTimestamp attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/transcriptionTimestamp.html
 *
 * @param int $offset
 * @param int $time_ms
 */
final readonly class TranscriptionTimestamp implements \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp
{
    use ConstructorTrait;

    public const TL = 'transcriptionTimestamp';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $time_ms,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            time_ms: (int) ($data['time_ms'] ?? 0),
        );
    }
}
