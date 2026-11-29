<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor, non-existent user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userEmpty.html
 *
 * @param int $id User identifier or `0`
 */
final readonly class UserEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\User
{
    use ConstructorTrait;

    public const TL = 'userEmpty';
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
