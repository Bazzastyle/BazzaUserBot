<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Exact read date of a private message we sent to another user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/outboxReadDate.html
 *
 * @param int $date UNIX timestamp with the read date.
 */
final readonly class OutboxReadDate implements \Bazzastyle\BazzaUserBot\Tl\Type\OutboxReadDate
{
    use ConstructorTrait;

    public const TL = 'outboxReadDate';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
        );
    }
}
