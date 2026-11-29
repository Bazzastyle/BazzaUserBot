<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Disallow the reception of specific gift types.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/disallowedGiftsSettings.html
 *
 * @param bool $disallow_unlimited_stargifts Disallow the reception of gifts with an unlimited
 *     supply (those with the
 *     [starGift](https://docs.madelineproto.xyz/API_docs/constructors/starGift.html).`limited`
 *     flag **not** set).
 * @param bool $disallow_limited_stargifts Disallow the reception of limited-supply gifts (those
 *     with the
 *     [starGift](https://docs.madelineproto.xyz/API_docs/constructors/starGift.html).`limited`
 *     flag set).
 * @param bool $disallow_unique_stargifts Disallow the reception of [collectible gifts
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param bool $disallow_premium_gifts Disallow the reception of [gifted Telegram Premium
 *     subscriptions
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param bool $disallow_stargifts_from_channels
 */
final readonly class DisallowedGiftsSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\DisallowedGiftsSettings
{
    use ConstructorTrait;

    public const TL = 'disallowedGiftsSettings';
    public const FLAG_TRUE = ['disallow_unlimited_stargifts', 'disallow_limited_stargifts', 'disallow_unique_stargifts', 'disallow_premium_gifts', 'disallow_stargifts_from_channels'];

    public function __construct(
        public bool $disallow_unlimited_stargifts = false,
        public bool $disallow_limited_stargifts = false,
        public bool $disallow_unique_stargifts = false,
        public bool $disallow_premium_gifts = false,
        public bool $disallow_stargifts_from_channels = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            disallow_unlimited_stargifts: (bool) ($data['disallow_unlimited_stargifts'] ?? false),
            disallow_limited_stargifts: (bool) ($data['disallow_limited_stargifts'] ?? false),
            disallow_unique_stargifts: (bool) ($data['disallow_unique_stargifts'] ?? false),
            disallow_premium_gifts: (bool) ($data['disallow_premium_gifts'] ?? false),
            disallow_stargifts_from_channels: (bool) ($data['disallow_stargifts_from_channels'] ?? false),
        );
    }
}
