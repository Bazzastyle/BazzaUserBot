<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Payment result
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentResult.html
 *
 * @param Type\Updates $updates Info about the payment
 */
final readonly class PaymentResult implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult
{
    use ConstructorTrait;

    public const TL = 'payments.paymentResult';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Updates $updates,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            updates: Hydrator::object($data['updates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class),
        );
    }
}
