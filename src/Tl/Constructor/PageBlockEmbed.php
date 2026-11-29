<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An embedded webpage
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockEmbed.html
 *
 * @param Type\PageCaption $caption Caption
 * @param bool $full_width Whether the block should be full width
 * @param bool $allow_scrolling Whether scrolling should be allowed
 * @param string|null $url Web page URL, if available
 * @param string|null $html HTML-markup of the embedded page
 * @param int|null $poster_photo_id Poster photo, if available
 * @param int|null $w Block width, if known
 * @param int|null $h Block height, if known
 */
final readonly class PageBlockEmbed implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockEmbed';
    public const FLAG_TRUE = ['full_width', 'allow_scrolling'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
        public bool $full_width = false,
        public bool $allow_scrolling = false,
        public ?string $url = null,
        public ?string $html = null,
        public ?int $poster_photo_id = null,
        public ?int $w = null,
        public ?int $h = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
            full_width: (bool) ($data['full_width'] ?? false),
            allow_scrolling: (bool) ($data['allow_scrolling'] ?? false),
            url: isset($data['url']) ? (string) $data['url'] : null,
            html: isset($data['html']) ? (string) $data['html'] : null,
            poster_photo_id: isset($data['poster_photo_id']) ? (int) $data['poster_photo_id'] : null,
            w: isset($data['w']) ? (int) $data['w'] : null,
            h: isset($data['h']) ? (int) $data['h'] : null,
        );
    }
}
