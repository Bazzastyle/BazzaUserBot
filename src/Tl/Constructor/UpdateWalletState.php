<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWalletState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWalletState.html
 *
 * @param Type\WalletState $state
 */
final readonly class UpdateWalletState implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWalletState';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WalletState $state,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WalletState::class),
        );
    }
}
