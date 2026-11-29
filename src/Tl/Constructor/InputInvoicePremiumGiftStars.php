<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to gift a Telegram Premium subscription to another user, paying with Telegram Stars.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoicePremiumGiftStars.html
 *
 * @param Type\InputUser $user_id Who will receive the gifted subscription.
 * @param int $months Duration of the subscription in months, must be one of the options with
 *     `currency == "XTR"` returned by
 *     [payments.getPremiumGiftCodeOptions](https://docs.madelineproto.xyz/API_docs/methods/payments.getPremiumGiftCodeOptions.html).
 * @param Type\TextWithEntities|null $message Message attached with the gift.
 */
final readonly class InputInvoicePremiumGiftStars implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoicePremiumGiftStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $user_id,
        public int $months,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: Hydrator::object($data['user_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            months: (int) ($data['months'] ?? 0),
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
