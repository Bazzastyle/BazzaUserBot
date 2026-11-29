<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputInvoicePremiumAuthCode attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoicePremiumAuthCode.html
 *
 * @param Type\InputStorePaymentPurpose $purpose
 */
final readonly class InputInvoicePremiumAuthCode implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoicePremiumAuthCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose $purpose,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            purpose: Hydrator::object($data['purpose'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose::class),
        );
    }
}
