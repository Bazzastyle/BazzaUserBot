<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The current account's Telegram Stars balance » has changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStarsBalance.html
 *
 * @param Type\StarsAmount $balance New balance.
 */
final readonly class UpdateStarsBalance implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStarsBalance';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $balance,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            balance: Hydrator::object($data['balance'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
        );
    }
}
