<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an additional payment method
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paymentFormMethod.html
 *
 * @param string $url URL to open in a webview to process the payment
 * @param string $title Payment method description
 */
final readonly class PaymentFormMethod implements \Bazzastyle\BazzaUserBot\Tl\Type\PaymentFormMethod
{
    use ConstructorTrait;

    public const TL = 'paymentFormMethod';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public string $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            title: (string) ($data['title'] ?? ''),
        );
    }
}
