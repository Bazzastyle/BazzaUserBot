<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a payment form, for payments to be using Telegram Stars, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.paymentFormStars.html
 *
 * @param int $form_id Form ID.
 * @param int $bot_id Bot ID.
 * @param string $title Form title
 * @param string $description Description
 * @param Type\Invoice $invoice Invoice
 * @param list<Type\User> $users Info about users mentioned in the other fields.
 * @param Type\WebDocument|null $photo Product photo
 */
final readonly class PaymentFormStars implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentForm
{
    use ConstructorTrait;

    public const TL = 'payments.paymentFormStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $form_id,
        public int $bot_id,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public array $users,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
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
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
        );
    }
}
