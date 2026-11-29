<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You were gifted some toncoins.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiftTon.html
 *
 * @param string $currency Name of a localized FIAT currency.
 * @param int $amount FIAT currency equivalent (in the currency specified in `currency`) of the
 *     amount specified in `crypto_amount`.
 * @param string $crypto_currency Name of the cryptocurrency.
 * @param int $crypto_amount Amount in the smallest unit of the cryptocurrency (for TONs, one
 *     billionth of a ton, AKA a nanoton).
 * @param string|null $transaction_id Transaction ID.
 */
final readonly class MessageActionGiftTon implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGiftTon';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $currency,
        public int $amount,
        public string $crypto_currency,
        public int $crypto_amount,
        public ?string $transaction_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            crypto_currency: (string) ($data['crypto_currency'] ?? ''),
            crypto_amount: (int) ($data['crypto_amount'] ?? 0),
            transaction_id: isset($data['transaction_id']) ? (string) $data['transaction_id'] : null,
        );
    }
}
