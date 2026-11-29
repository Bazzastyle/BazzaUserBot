<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An owned collectible gift » as emoji status.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiStatusCollectible.html
 *
 * @param int $collectible_id ID of the collectible (from
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html).`id`).
 * @param int $document_id ID of the [custom emoji](https://core.telegram.org/api/custom-emoji)
 *     representing the status.
 * @param string $title Name of the collectible.
 * @param string $slug Unique identifier of the collectible that may be used to create a
 *     [collectible gift link
 *     »](https://core.telegram.org/api/links#collectible-gift-link) for the
 *     current collectible, or to fetch further info about the collectible using
 *     [payments.getUniqueStarGift](https://docs.madelineproto.xyz/API_docs/methods/payments.getUniqueStarGift.html).
 * @param int $pattern_document_id The ID of a pattern to apply on the profile's backdrop,
 *     correlated to the
 *     [starGiftAttributePattern](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributePattern.html)
 *     from the gift in `slug`.
 * @param int $center_color Color of the center of the profile backdrop in RGB24 format, from the
 *     gift's
 *     [starGiftAttributeBackdrop](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeBackdrop.html).
 * @param int $edge_color Color of the edges of the profile backdrop in RGB24 format, from the
 *     gift's
 *     [starGiftAttributeBackdrop](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeBackdrop.html).
 * @param int $pattern_color Color of the `pattern_document_id` applied on the profile backdrop in
 *     RGB24 format, from the gift's
 *     [starGiftAttributeBackdrop](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeBackdrop.html).
 * @param int $text_color Color of text on the profile backdrop in RGB24 format, from the gift's
 *     [starGiftAttributeBackdrop](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeBackdrop.html).
 * @param int|null $until If set, the emoji status will be active until the specified unixtime.
 */
final readonly class EmojiStatusCollectible implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus
{
    use ConstructorTrait;

    public const TL = 'emojiStatusCollectible';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $collectible_id,
        public int $document_id,
        public string $title,
        public string $slug,
        public int $pattern_document_id,
        public int $center_color,
        public int $edge_color,
        public int $pattern_color,
        public int $text_color,
        public ?int $until = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collectible_id: (int) ($data['collectible_id'] ?? 0),
            document_id: (int) ($data['document_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            pattern_document_id: (int) ($data['pattern_document_id'] ?? 0),
            center_color: (int) ($data['center_color'] ?? 0),
            edge_color: (int) ($data['edge_color'] ?? 0),
            pattern_color: (int) ($data['pattern_color'] ?? 0),
            text_color: (int) ($data['text_color'] ?? 0),
            until: isset($data['until']) ? (int) $data['until'] : null,
        );
    }
}
