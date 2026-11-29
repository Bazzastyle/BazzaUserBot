<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Validated user-provided info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.validatedRequestedInfo.html
 *
 * @param string|null $id ID
 * @param list<Type\ShippingOption>|null $shipping_options Shipping options
 */
final readonly class ValidatedRequestedInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ValidatedRequestedInfo
{
    use ConstructorTrait;

    public const TL = 'payments.validatedRequestedInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $id = null,
        public ?array $shipping_options = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (string) $data['id'] : null,
            shipping_options: isset($data['shipping_options']) ? Hydrator::list($data['shipping_options'], \Bazzastyle\BazzaUserBot\Tl\Type\ShippingOption::class) : null,
        );
    }
}
