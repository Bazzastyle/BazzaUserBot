<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The difference is too long, and the specified state must be used to refetch updates.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.differenceTooLong.html
 *
 * @param int $pts The new state to use.
 */
final readonly class DifferenceTooLong implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference
{
    use ConstructorTrait;

    public const TL = 'updates.differenceTooLong';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
        );
    }
}
