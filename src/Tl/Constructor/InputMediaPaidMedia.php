<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Paid media, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaPaidMedia.html
 *
 * @param int $stars_amount The price of the media in [Telegram
 *     Stars](https://core.telegram.org/api/stars).
 * @param list<Type\InputMedia> $extended_media Photos or videos.
 * @param string|null $payload Bots only, specifies a custom payload that will then be passed in
 *     [updateBotPurchasedPaidMedia](https://docs.madelineproto.xyz/API_docs/constructors/updateBotPurchasedPaidMedia.html)
 *     when a payment is made (this field will not be visible to the user)
 */
final readonly class InputMediaPaidMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaPaidMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $stars_amount,
        public array $extended_media,
        public ?string $payload = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars_amount: (int) ($data['stars_amount'] ?? 0),
            extended_media: Hydrator::list($data['extended_media'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class),
            payload: isset($data['payload']) ? (string) $data['payload'] : null,
        );
    }
}
