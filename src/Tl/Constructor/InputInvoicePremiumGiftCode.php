<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used if the user wishes to start a channel/supergroup giveaway or send some giftcodes to members
 *     of a channel/supergroup, in exchange for boosts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoicePremiumGiftCode.html
 *
 * @param Type\InputStorePaymentPurpose $purpose Should be populated with
 *     [inputStorePaymentPremiumGiveaway](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentPremiumGiveaway.html)
 *     for
 *     [giveaways](https://core.telegram.org/api/giveaways)
 *     and
 *     [inputStorePaymentPremiumGiftCode](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentPremiumGiftCode.html)
 *     for
 *     [gifts](https://core.telegram.org/api/giveaways).
 * @param Type\PremiumGiftCodeOption $option Should be populated with one of the giveaway options
 *     returned by
 *     [payments.getPremiumGiftCodeOptions](https://docs.madelineproto.xyz/API_docs/methods/payments.getPremiumGiftCodeOptions.html),
 *     see the [giveaways
 *     »](https://core.telegram.org/api/giveaways)
 *     documentation for more info.
 */
final readonly class InputInvoicePremiumGiftCode implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoicePremiumGiftCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose $purpose,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PremiumGiftCodeOption $option,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            purpose: Hydrator::object($data['purpose'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose::class),
            option: Hydrator::object($data['option'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PremiumGiftCodeOption::class),
        );
    }
}
