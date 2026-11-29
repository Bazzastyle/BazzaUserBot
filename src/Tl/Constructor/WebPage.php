<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Webpage preview
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPage.html
 *
 * @param int $id Preview ID
 * @param string $url URL of previewed webpage
 * @param string $display_url Webpage URL to be displayed to the user
 * @param int $hash
 * @param bool $has_large_media Whether the size of the media in the preview can be changed.
 * @param bool $video_cover_photo Represents a custom [video
 *     cover](https://core.telegram.org/api/files#video-covers).
 * @param string|null $type Type of the web page. One of the following: <!-- start type --> - `app`
 *     - `article` - `document` - `gif` - `photo` - `profile` -
 *     `telegram_album` - `telegram_background` - `telegram_bot` -
 *     `telegram_botapp` - `telegram_call` - `telegram_channel` -
 *     `telegram_channel_boost` - `telegram_channel_direct` -
 *     `telegram_channel_request` - `telegram_chat` - `telegram_chat_request` -
 *     `telegram_chatlist` - `telegram_collection` - `telegram_community` -
 *     `telegram_giftcode` - `telegram_group_boost` - `telegram_livestream` -
 *     `telegram_megagroup` - `telegram_megagroup_request` - `telegram_message`
 *     - `telegram_nft` - `telegram_stickerset` - `telegram_story` -
 *     `telegram_story_album` - `telegram_theme` - `telegram_user` -
 *     `telegram_videochat` - `telegram_voicechat` - `video` <!-- end type -->
 * @param string|null $site_name Short name of the site (e.g., Google Docs, App Store)
 * @param string|null $title Title of the content
 * @param string|null $description Content description
 * @param Type\Photo|null $photo Image representing the content
 * @param string|null $embed_url URL to show in the embedded preview
 * @param string|null $embed_type MIME type of the embedded preview, (e.g., text/html or video/mp4)
 * @param int|null $embed_width Width of the embedded preview
 * @param int|null $embed_height Height of the embedded preview
 * @param int|null $duration Duration of the content, in seconds
 * @param string|null $author Author of the content
 * @param Type\Document|null $document Preview of the content as a media file
 * @param Type\Page|null $cached_page Page contents in [instant
 *     view](https://instantview.telegram.org) format
 * @param list<Type\WebPageAttribute>|null $attributes Webpage attributes
 */
final readonly class WebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPage
{
    use ConstructorTrait;

    public const TL = 'webPage';
    public const FLAG_TRUE = ['has_large_media', 'video_cover_photo'];

    public function __construct(
        public int $id,
        public string $url,
        public string $display_url,
        public int $hash,
        public bool $has_large_media = false,
        public bool $video_cover_photo = false,
        public ?string $type = null,
        public ?string $site_name = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
        public ?string $embed_url = null,
        public ?string $embed_type = null,
        public ?int $embed_width = null,
        public ?int $embed_height = null,
        public ?int $duration = null,
        public ?string $author = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Page $cached_page = null,
        public ?array $attributes = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            url: (string) ($data['url'] ?? ''),
            display_url: (string) ($data['display_url'] ?? ''),
            hash: (int) ($data['hash'] ?? 0),
            has_large_media: (bool) ($data['has_large_media'] ?? false),
            video_cover_photo: (bool) ($data['video_cover_photo'] ?? false),
            type: isset($data['type']) ? (string) $data['type'] : null,
            site_name: isset($data['site_name']) ? (string) $data['site_name'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            embed_url: isset($data['embed_url']) ? (string) $data['embed_url'] : null,
            embed_type: isset($data['embed_type']) ? (string) $data['embed_type'] : null,
            embed_width: isset($data['embed_width']) ? (int) $data['embed_width'] : null,
            embed_height: isset($data['embed_height']) ? (int) $data['embed_height'] : null,
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
            author: isset($data['author']) ? (string) $data['author'] : null,
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            cached_page: isset($data['cached_page']) ? Hydrator::object($data['cached_page'], \Bazzastyle\BazzaUserBot\Tl\Type\Page::class) : null,
            attributes: isset($data['attributes']) ? Hydrator::list($data['attributes'], \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute::class) : null,
        );
    }
}
