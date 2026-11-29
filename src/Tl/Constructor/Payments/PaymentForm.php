<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Payment form
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentForm.html
 *
 * @param int $form_id Form ID
 * @param int $bot_id Bot ID
 * @param string $title Form title
 * @param string $description Description
 * @param Type\Invoice $invoice Invoice
 * @param int $provider_id Payment provider ID.
 * @param string $url Payment form URL
 * @param list<Type\User> $users Users
 * @param bool $can_save_credentials Whether the user can choose to save credentials.
 * @param bool $password_missing Indicates that the user can save payment credentials, but only
 *     after setting up a [2FA
 *     password](https://core.telegram.org/api/srp) (currently the account
 *     doesn't have a [2FA password](https://core.telegram.org/api/srp))
 * @param Type\WebDocument|null $photo Product photo
 * @param string|null $native_provider Payment provider name. One of the following: - `stripe`
 * @param Type\DataJSON|null $native_params Contains information about the payment provider, if
 *     available, to support it natively without the need for
 *     opening the URL. A JSON object that can contain the
 *     following fields: - `apple_pay_merchant_id`: Apple Pay
 *     merchant ID - `google_pay_public_key`: Google Pay public
 *     key - `need_country`: True, if the user country must be
 *     provided, - `need_zip`: True, if the user ZIP/postal
 *     code must be provided, - `need_cardholder_name`: True,
 *     if the cardholder name must be provided
 * @param list<Type\PaymentFormMethod>|null $additional_methods Additional payment methods
 * @param Type\PaymentRequestedInfo|null $saved_info Saved server-side order information
 * @param list<Type\PaymentSavedCredentials>|null $saved_credentials Contains information about
 *     saved card credentials
 */
final readonly class PaymentForm implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentForm
{
    use ConstructorTrait;

    public const TL = 'payments.paymentForm';
    public const FLAG_TRUE = ['can_save_credentials', 'password_missing'];

    public function __construct(
        public int $form_id,
        public int $bot_id,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public int $provider_id,
        public string $url,
        public array $users,
        public bool $can_save_credentials = false,
        public bool $password_missing = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?string $native_provider = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $native_params = null,
        public ?array $additional_methods = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo $saved_info = null,
        public ?array $saved_credentials = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            form_id: (int) ($data['form_id'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            invoice: Hydrator::object($data['invoice'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Invoice::class),
            provider_id: (int) ($data['provider_id'] ?? 0),
            url: (string) ($data['url'] ?? ''),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            can_save_credentials: (bool) ($data['can_save_credentials'] ?? false),
            password_missing: (bool) ($data['password_missing'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            native_provider: isset($data['native_provider']) ? (string) $data['native_provider'] : null,
            native_params: isset($data['native_params']) ? Hydrator::object($data['native_params'], \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class) : null,
            additional_methods: isset($data['additional_methods']) ? Hydrator::list($data['additional_methods'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentFormMethod::class) : null,
            saved_info: isset($data['saved_info']) ? Hydrator::object($data['saved_info'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo::class) : null,
            saved_credentials: isset($data['saved_credentials']) ? Hydrator::list($data['saved_credentials'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentSavedCredentials::class) : null,
        );
    }
}
