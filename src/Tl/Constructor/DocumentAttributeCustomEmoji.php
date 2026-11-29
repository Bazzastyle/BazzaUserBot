<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a custom emoji
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeCustomEmoji.html
 *
 * @param string $alt The actual emoji
 * @param Type\InputStickerSet $stickerset The emoji stickerset to which this emoji belongs.
 * @param bool $free Whether this custom emoji can be sent by non-Premium users
 * @param bool $text_color Whether the color of this TGS custom emoji should be changed to the text
 *     color when used in messages, the accent color if used as emoji status,
 *     white on chat photos, or another appropriate color based on context.
 */
final readonly class DocumentAttributeCustomEmoji implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeCustomEmoji';
    public const FLAG_TRUE = ['free', 'text_color'];

    public function __construct(
        public string $alt,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $stickerset,
        public bool $free = false,
        public bool $text_color = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            alt: (string) ($data['alt'] ?? ''),
            stickerset: Hydrator::object($data['stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
            free: (bool) ($data['free'] ?? false),
            text_color: (bool) ($data['text_color'] ?? false),
        );
    }
}
