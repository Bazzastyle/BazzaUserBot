<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletUserAddress attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletUserAddress.html
 *
 * @param string $address
 * @param string $public_key
 * @param int|null $user_id
 */
final readonly class WalletUserAddress implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletUserAddress
{
    use ConstructorTrait;

    public const TL = 'walletUserAddress';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public string $public_key,
        public ?int $user_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            public_key: (string) ($data['public_key'] ?? ''),
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
        );
    }
}
