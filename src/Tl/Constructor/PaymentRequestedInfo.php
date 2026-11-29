<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Order info provided by the user
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paymentRequestedInfo.html
 *
 * @param string|null $name User's full name
 * @param string|null $phone User's phone number
 * @param string|null $email User's email address
 * @param Type\PostAddress|null $shipping_address User's shipping address
 */
final readonly class PaymentRequestedInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo
{
    use ConstructorTrait;

    public const TL = 'paymentRequestedInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PostAddress $shipping_address = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: isset($data['name']) ? (string) $data['name'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            shipping_address: isset($data['shipping_address']) ? Hydrator::object($data['shipping_address'], \Bazzastyle\BazzaUserBot\Tl\Type\PostAddress::class) : null,
        );
    }
}
