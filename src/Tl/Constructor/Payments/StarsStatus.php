<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the current Telegram Star subscriptions, balance and transaction history ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starsStatus.html
 *
 * @param Type\StarsAmount $balance Current Telegram Star balance.
 * @param list<Type\Chat> $chats Chats mentioned in `history`.
 * @param list<Type\User> $users Users mentioned in `history`.
 * @param list<Type\StarsSubscription>|null $subscriptions Info about current Telegram Star
 *     subscriptions, only returned when
 *     invoking
 *     [payments.getStarsTransactions](https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsTransactions.html)
 *     and
 *     [payments.getStarsSubscriptions](https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsSubscriptions.html).
 * @param string|null $subscriptions_next_offset Offset for pagination of subscriptions: only usable
 *     and returned when invoking
 *     [payments.getStarsSubscriptions](https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsSubscriptions.html).
 * @param int|null $subscriptions_missing_balance The number of Telegram Stars the user should buy
 *     to be able to extend expired subscriptions soon
 *     (i.e. the current balance is not enough to extend
 *     all expired subscriptions).
 * @param list<Type\StarsTransaction>|null $history List of Telegram Star transactions (partial if
 *     `next_offset` is set).
 * @param string|null $next_offset Offset to use to fetch more transactions from the transaction
 *     history using
 *     [payments.getStarsTransactions](https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsTransactions.html).
 */
final readonly class StarsStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus
{
    use ConstructorTrait;

    public const TL = 'payments.starsStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $balance,
        public array $chats,
        public array $users,
        public ?array $subscriptions = null,
        public ?string $subscriptions_next_offset = null,
        public ?int $subscriptions_missing_balance = null,
        public ?array $history = null,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            balance: Hydrator::object($data['balance'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            subscriptions: isset($data['subscriptions']) ? Hydrator::list($data['subscriptions'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscription::class) : null,
            subscriptions_next_offset: isset($data['subscriptions_next_offset']) ? (string) $data['subscriptions_next_offset'] : null,
            subscriptions_missing_balance: isset($data['subscriptions_missing_balance']) ? (int) $data['subscriptions_missing_balance'] : null,
            history: isset($data['history']) ? Hydrator::list($data['history'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransaction::class) : null,
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
