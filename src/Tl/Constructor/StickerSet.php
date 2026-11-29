<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a stickerset (stickerpack)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerSet.html
 *
 * @param int $id ID of the stickerset
 * @param int $access_hash Access hash of stickerset
 * @param string $title Title of stickerset
 * @param string $short_name Short name of stickerset, used when sharing stickerset using
 *     [stickerset deep
 *     links](https://core.telegram.org/api/links#stickerset-links).
 * @param int $count Number of stickers in pack
 * @param int $hash
 * @param bool $archived Whether this stickerset was archived (due to too many saved stickers in the
 *     current account)
 * @param bool $official Is this stickerset official
 * @param bool $masks Is this a mask stickerset
 * @param bool $emojis This is a custom emoji stickerset
 * @param bool $text_color Whether the color of this TGS custom emoji stickerset should be changed
 *     to the text color when used in messages, the accent color if used as
 *     emoji status, white on chat photos, or another appropriate color based on
 *     context.
 * @param bool $channel_emoji_status If set, this custom emoji stickerset can be used in
 *     [channel/supergroup emoji
 *     statuses](https://core.telegram.org/api/emoji-status).
 * @param bool $creator Whether we created this stickerset
 * @param int|null $installed_date When was this stickerset installed
 * @param list<Type\PhotoSize>|null $thumbs Stickerset thumbnail
 * @param int|null $thumb_dc_id DC ID of thumbnail
 * @param int|null $thumb_version Thumbnail version
 * @param int|null $thumb_document_id Document ID of custom emoji thumbnail, fetch the document
 *     using
 *     [messages.getCustomEmojiDocuments](https://docs.madelineproto.xyz/API_docs/methods/messages.getCustomEmojiDocuments.html)
 */
final readonly class StickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet
{
    use ConstructorTrait;

    public const TL = 'stickerSet';
    public const FLAG_TRUE = ['archived', 'official', 'masks', 'emojis', 'text_color', 'channel_emoji_status', 'creator'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $title,
        public string $short_name,
        public int $count,
        public int $hash,
        public bool $archived = false,
        public bool $official = false,
        public bool $masks = false,
        public bool $emojis = false,
        public bool $text_color = false,
        public bool $channel_emoji_status = false,
        public bool $creator = false,
        public ?int $installed_date = null,
        public ?array $thumbs = null,
        public ?int $thumb_dc_id = null,
        public ?int $thumb_version = null,
        public ?int $thumb_document_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            short_name: (string) ($data['short_name'] ?? ''),
            count: (int) ($data['count'] ?? 0),
            hash: (int) ($data['hash'] ?? 0),
            archived: (bool) ($data['archived'] ?? false),
            official: (bool) ($data['official'] ?? false),
            masks: (bool) ($data['masks'] ?? false),
            emojis: (bool) ($data['emojis'] ?? false),
            text_color: (bool) ($data['text_color'] ?? false),
            channel_emoji_status: (bool) ($data['channel_emoji_status'] ?? false),
            creator: (bool) ($data['creator'] ?? false),
            installed_date: isset($data['installed_date']) ? (int) $data['installed_date'] : null,
            thumbs: isset($data['thumbs']) ? Hydrator::list($data['thumbs'], \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize::class) : null,
            thumb_dc_id: isset($data['thumb_dc_id']) ? (int) $data['thumb_dc_id'] : null,
            thumb_version: isset($data['thumb_version']) ? (int) $data['thumb_version'] : null,
            thumb_document_id: isset($data['thumb_document_id']) ? (int) $data['thumb_document_id'] : null,
        );
    }
}
