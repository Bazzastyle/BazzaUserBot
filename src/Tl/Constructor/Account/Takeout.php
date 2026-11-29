<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Takeout info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.takeout.html
 *
 * @param int $id Takeout ID
 */
final readonly class Takeout implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\Takeout
{
    use ConstructorTrait;

    public const TL = 'account.takeout';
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
