<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.transactions attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.transactions.html
 *
 * @param int $balance
 * @param list<Type\WalletTransaction> $transactions
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param string|null $next_offset
 */
final readonly class Transactions implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions
{
    use ConstructorTrait;

    public const TL = 'wallet.transactions';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $balance,
        public array $transactions,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            balance: (int) ($data['balance'] ?? 0),
            transactions: Hydrator::list($data['transactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransaction::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
