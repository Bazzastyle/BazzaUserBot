<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Receipt for payment made using Telegram Stars.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentReceiptStars.html
 *
 * @param int $date Date of generation
 * @param int $bot_id Bot ID
 * @param string $title Title
 * @param string $description Description
 * @param Type\Invoice $invoice Invoice
 * @param string $currency Currency, always `XTR`.
 * @param int $total_amount Amount of [Telegram Stars](https://core.telegram.org/api/stars).
 * @param string $transaction_id Transaction ID
 * @param list<Type\User> $users Info about users mentioned in the other fields.
 * @param Type\WebDocument|null $photo Product photo
 */
final readonly class PaymentReceiptStars implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentReceipt
{
    use ConstructorTrait;

    public const TL = 'payments.paymentReceiptStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public int $bot_id,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public string $currency,
        public int $total_amount,
        public string $transaction_id,
        public array $users,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            invoice: Hydrator::object($data['invoice'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Invoice::class),
            currency: (string) ($data['currency'] ?? ''),
            total_amount: (int) ($data['total_amount'] ?? 0),
            transaction_id: (string) ($data['transaction_id'] ?? ''),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
        );
    }
}
