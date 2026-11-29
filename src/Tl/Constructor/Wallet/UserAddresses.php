<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.userAddresses attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.userAddresses.html
 *
 * @param list<Type\WalletUserAddress> $addresses
 * @param list<Type\User> $users
 */
final readonly class UserAddresses implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\UserAddresses
{
    use ConstructorTrait;

    public const TL = 'wallet.userAddresses';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $addresses,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            addresses: Hydrator::list($data['addresses'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WalletUserAddress::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
