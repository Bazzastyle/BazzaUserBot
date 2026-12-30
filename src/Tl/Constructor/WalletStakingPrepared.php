<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletStakingPrepared attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletStakingPrepared.html
 *
 * @param string $destination
 * @param int $value
 * @param string $body
 */
final readonly class WalletStakingPrepared implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingPrepared
{
    use ConstructorTrait;

    public const TL = 'walletStakingPrepared';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $destination,
        public int $value,
        public string $body,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            destination: (string) ($data['destination'] ?? ''),
            value: (int) ($data['value'] ?? 0),
            body: (string) ($data['body'] ?? ''),
        );
    }
}
