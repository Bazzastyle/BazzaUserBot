<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Instant view page
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/page.html
 *
 * @param string $url Original page HTTP URL
 * @param list<Type\PageBlock> $blocks Page elements (like with HTML elements, only as TL
 *     constructors)
 * @param list<Type\Photo> $photos Photos in page
 * @param list<Type\Document> $documents Media in page
 * @param bool $part Indicates that not full page preview is available to the client and it will
 *     need to fetch full Instant View from the server using
 *     [messages.getWebPagePreview](https://docs.madelineproto.xyz/API_docs/methods/messages.getWebPagePreview.html).
 * @param bool $rtl Whether the page contains RTL text
 * @param bool $v2 Whether this is an [IV
 *     v2](https://instantview.telegram.org/docs#what-39s-new-in-2-0) page
 * @param int|null $views View count
 */
final readonly class Page implements \Bazzastyle\BazzaUserBot\Tl\Type\Page
{
    use ConstructorTrait;

    public const TL = 'page';
    public const FLAG_TRUE = ['part', 'rtl', 'v2'];

    public function __construct(
        public string $url,
        public array $blocks,
        public array $photos,
        public array $documents,
        public bool $part = false,
        public bool $rtl = false,
        public bool $v2 = false,
        public ?int $views = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            photos: Hydrator::list($data['photos'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            documents: Hydrator::list($data['documents'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            part: (bool) ($data['part'] ?? false),
            rtl: (bool) ($data['rtl'] ?? false),
            v2: (bool) ($data['v2'] ?? false),
            views: isset($data['views']) ? (int) $data['views'] : null,
        );
    }
}
