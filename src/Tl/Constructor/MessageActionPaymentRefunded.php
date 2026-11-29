<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a payment refund (service message received by both users and bots).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaymentRefunded.html
 *
 * @param Type\Peer $peer Identifier of the peer that returned the funds.
 * @param string $currency Currency, `XTR` for Telegram Stars.
 * @param int $total_amount Total price in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount =
 *     145`. See the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
 *     it shows the number of digits past the decimal point for each currency
 *     (2 for the majority of currencies).
 * @param Type\PaymentCharge $charge Provider payment identifier
 * @param string|null $payload Bot specified invoice payload (only received by bots).
 */
final readonly class MessageActionPaymentRefunded implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPaymentRefunded';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public string $currency,
        public int $total_amount,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PaymentCharge $charge,
        public ?string $payload = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            charge: Hydrator::object($data['charge'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PaymentCharge::class),
            payload: isset($data['payload']) ? (string) $data['payload'] : null,
        );
    }
}
