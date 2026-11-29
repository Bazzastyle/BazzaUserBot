<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallEmpty.html
 *
 * @param int $id Call ID
 */
final readonly class PhoneCallEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCallEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
