<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Official apps may receive this constructor, indicating that due to the high cost of SMS
 *     verification codes for the user's country/provider, the user must purchase a Telegram Premium
 *     subscription in order to proceed with the login/signup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodePaymentRequired.html
 *
 * @param string $store_product Store identifier of the Telegram Premium subscription.
 * @param string $phone_code_hash Phone code hash, to be stored and later re-used with
 *     [auth.signIn](https://docs.madelineproto.xyz/API_docs/methods/auth.signIn.html)
 * @param string $support_email_address An email address that can be contacted for more information
 *     about this request.
 * @param string $support_email_subject The mandatory subject for the email.
 * @param int $premium_days
 * @param string $currency
 * @param int $amount
 */
final readonly class SentCodePaymentRequired implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodePaymentRequired';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $store_product,
        public string $phone_code_hash,
        public string $support_email_address,
        public string $support_email_subject,
        public int $premium_days,
        public string $currency,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            store_product: (string) ($data['store_product'] ?? ''),
            phone_code_hash: (string) ($data['phone_code_hash'] ?? ''),
            support_email_address: (string) ($data['support_email_address'] ?? ''),
            support_email_subject: (string) ($data['support_email_subject'] ?? ''),
            premium_days: (int) ($data['premium_days'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
