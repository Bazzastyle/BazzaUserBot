<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Birthday information for a user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/birthday.html
 *
 * @param int $day Birth day
 * @param int $month Birth month
 * @param int|null $year (Optional) birth year.
 */
final readonly class Birthday implements \Bazzastyle\BazzaUserBot\Tl\Type\Birthday
{
    use ConstructorTrait;

    public const TL = 'birthday';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $day,
        public int $month,
        public ?int $year = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            day: (int) ($data['day'] ?? 0),
            month: (int) ($data['month'] ?? 0),
            year: isset($data['year']) ? (int) $data['year'] : null,
        );
    }
}
