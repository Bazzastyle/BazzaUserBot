<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a payment form for a gift, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentFormStarGift.html
 *
 * @param int $form_id Form ID.
 * @param Type\Invoice $invoice Invoice
 */
final readonly class PaymentFormStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentForm
{
    use ConstructorTrait;

    public const TL = 'payments.paymentFormStarGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $form_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            form_id: (int) ($data['form_id'] ?? 0),
            invoice: Hydrator::object($data['invoice'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Invoice::class),
        );
    }
}
