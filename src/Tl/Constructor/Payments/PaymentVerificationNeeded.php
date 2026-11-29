<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Payment was not successful, additional verification is needed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentVerificationNeeded.html
 *
 * @param string $url URL for additional payment credentials verification
 */
final readonly class PaymentVerificationNeeded implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult
{
    use ConstructorTrait;

    public const TL = 'payments.paymentVerificationNeeded';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
