<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Apple pay payment credentials
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPaymentCredentialsApplePay.html
 *
 * @param Type\DataJSON $payment_data Payment data
 */
final readonly class InputPaymentCredentialsApplePay implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPaymentCredentials
{
    use ConstructorTrait;

    public const TL = 'inputPaymentCredentialsApplePay';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $payment_data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payment_data: Hydrator::object($data['payment_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
