<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No events.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.differenceEmpty.html
 *
 * @param int $date Current date
 * @param int $seq Number of sent updates
 */
final readonly class DifferenceEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference
{
    use ConstructorTrait;

    public const TL = 'updates.differenceEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public int $seq,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            seq: (int) ($data['seq'] ?? 0),
        );
    }
}
