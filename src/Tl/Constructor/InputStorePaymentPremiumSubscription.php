<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a Telegram Premium purchase
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentPremiumSubscription.html
 *
 * @param bool $restore Pass true if this is a restore of a Telegram Premium purchase; only for the
 *     App Store
 * @param bool $upgrade Pass true if this is an upgrade from a monthly subscription to a yearly
 *     subscription; only for App Store
 */
final readonly class InputStorePaymentPremiumSubscription implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentPremiumSubscription';
    public const FLAG_TRUE = ['restore', 'upgrade'];

    public function __construct(
        public bool $restore = false,
        public bool $upgrade = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            restore: (bool) ($data['restore'] ?? false),
            upgrade: (bool) ($data['upgrade'] ?? false),
        );
    }
}
