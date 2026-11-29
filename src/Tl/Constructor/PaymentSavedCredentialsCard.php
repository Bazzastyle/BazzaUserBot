<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Saved credit card
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paymentSavedCredentialsCard.html
 *
 * @param string $id Card ID
 * @param string $title Title
 */
final readonly class PaymentSavedCredentialsCard implements \Bazzastyle\BazzaUserBot\Tl\Type\PaymentSavedCredentials
{
    use ConstructorTrait;

    public const TL = 'paymentSavedCredentialsCard';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
        );
    }
}
