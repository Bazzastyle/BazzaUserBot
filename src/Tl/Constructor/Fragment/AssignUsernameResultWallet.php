<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Fragment;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * fragment.assignUsernameResultWallet attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/fragment.assignUsernameResultWallet.html
 *
 * @param string $nft_address
 * @param string $payload
 * @param int $amount
 */
final readonly class AssignUsernameResultWallet implements \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\AssignUsernameResult
{
    use ConstructorTrait;

    public const TL = 'fragment.assignUsernameResultWallet';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $nft_address,
        public string $payload,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nft_address: (string) ($data['nft_address'] ?? ''),
            payload: (string) ($data['payload'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
