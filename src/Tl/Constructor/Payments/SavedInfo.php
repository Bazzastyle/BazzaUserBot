<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Saved server-side order information
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.savedInfo.html
 *
 * @param bool $has_saved_credentials Whether the user has some saved payment credentials
 * @param Type\PaymentRequestedInfo|null $saved_info Saved server-side order information
 */
final readonly class SavedInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedInfo
{
    use ConstructorTrait;

    public const TL = 'payments.savedInfo';
    public const FLAG_TRUE = ['has_saved_credentials'];

    public function __construct(
        public bool $has_saved_credentials = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo $saved_info = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            has_saved_credentials: (bool) ($data['has_saved_credentials'] ?? false),
            saved_info: isset($data['saved_info']) ? Hydrator::object($data['saved_info'], \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo::class) : null,
        );
    }
}
