<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Payment identifier
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paymentCharge.html
 *
 * @param string $id Telegram payment identifier
 * @param string $provider_charge_id Provider payment identifier
 */
final readonly class PaymentCharge implements \Bazzastyle\BazzaUserBot\Tl\Type\PaymentCharge
{
    use ConstructorTrait;

    public const TL = 'paymentCharge';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $provider_charge_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            provider_charge_id: (string) ($data['provider_charge_id'] ?? ''),
        );
    }
}
