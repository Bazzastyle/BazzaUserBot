<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletStakingActionDeposit attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletStakingActionDeposit.html
 */
final readonly class WalletStakingActionDeposit implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletStakingAction
{
    use ConstructorTrait;

    public const TL = 'walletStakingActionDeposit';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
