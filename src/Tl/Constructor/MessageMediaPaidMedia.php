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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaPaidMedia.html
 *
 * @param int $stars_amount The price of the media in [Telegram
 *     Stars](https://core.telegram.org/api/stars).
 * @param list<Type\MessageExtendedMedia> $extended_media Either the paid-for media, or super low
 *     resolution media previews if the media
 *     wasn't purchased yet, [see here
 *     »](https://core.telegram.org/api/paid-media#viewing-paid-media)
 *     for more info.
 */
final readonly class MessageMediaPaidMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaPaidMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $stars_amount,
        public array $extended_media,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars_amount: (int) ($data['stars_amount'] ?? 0),
            extended_media: Hydrator::list($data['extended_media'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia::class),
        );
    }
}
