<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Google Pay payment credentials
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPaymentCredentialsGooglePay.html
 *
 * @param Type\DataJSON $payment_token Payment token
 */
final readonly class InputPaymentCredentialsGooglePay implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPaymentCredentials
{
    use ConstructorTrait;

    public const TL = 'inputPaymentCredentialsGooglePay';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $payment_token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payment_token: Hydrator::object($data['payment_token'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
