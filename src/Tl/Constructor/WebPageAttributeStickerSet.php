<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a stickerset », for a webPage preview of a stickerset deep link » (the
 *     webPage will have a type of telegram_stickerset).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeStickerSet.html
 *
 * @param list<Type\Document> $stickers A subset of the stickerset in the stickerset.
 * @param bool $emojis Whether this i s a [custom emoji
 *     stickerset](https://core.telegram.org/api/custom-emoji).
 * @param bool $text_color Whether the color of this TGS custom emoji stickerset should be changed
 *     to the text color when used in messages, the accent color if used as
 *     emoji status, white on chat photos, or another appropriate color based on
 *     context.
 */
final readonly class WebPageAttributeStickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeStickerSet';
    public const FLAG_TRUE = ['emojis', 'text_color'];

    public function __construct(
        public array $stickers,
        public bool $emojis = false,
        public bool $text_color = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stickers: Hydrator::list($data['stickers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            emojis: (bool) ($data['emojis'] ?? false),
            text_color: (bool) ($data['text_color'] ?? false),
        );
    }
}
