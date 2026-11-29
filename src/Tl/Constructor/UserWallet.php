<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * userWallet attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userWallet.html
 *
 * @param string $address
 * @param int $balance
 * @param string|null $public_key
 * @param string|null $state_init
 */
final readonly class UserWallet implements \Bazzastyle\BazzaUserBot\Tl\Type\UserWallet
{
    use ConstructorTrait;

    public const TL = 'userWallet';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public int $balance,
        public ?string $public_key = null,
        public ?string $state_init = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            balance: (int) ($data['balance'] ?? 0),
            public_key: isset($data['public_key']) ? (string) $data['public_key'] : null,
            state_init: isset($data['state_init']) ? (string) $data['state_init'] : null,
        );
    }
}
