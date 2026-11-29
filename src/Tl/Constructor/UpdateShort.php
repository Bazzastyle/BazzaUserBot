<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Shortened constructor containing info on one update not requiring auxiliary data
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateShort.html
 *
 * @param Type\Update $update Update
 * @param int $date Date of event
 */
final readonly class UpdateShort implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates
{
    use ConstructorTrait;

    public const TL = 'updateShort';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Update $update,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            update: Hydrator::object($data['update'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Update::class),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
