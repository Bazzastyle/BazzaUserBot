<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to top up the Telegram Stars balance of the current account or someone else's account, or to
 *     start a Telegram Star giveaway ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStars.html
 *
 * @param Type\InputStorePaymentPurpose $purpose An
 *     [inputStorePaymentStarsGiveaway](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsGiveaway.html),
 *     [inputStorePaymentStarsTopup](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsTopup.html)
 *     or
 *     [inputStorePaymentStarsGift](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsGift.html).
 */
final readonly class InputInvoiceStars implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStars';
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
