<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An embedded post
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockEmbedPost.html
 *
 * @param string $url Web page URL
 * @param int $webpage_id ID of generated webpage preview
 * @param int $author_photo_id ID of the author's photo
 * @param string $author Author name
 * @param int $date Creation date
 * @param list<Type\PageBlock> $blocks Post contents
 * @param Type\PageCaption $caption Caption
 */
final readonly class PageBlockEmbedPost implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockEmbedPost';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $webpage_id,
        public int $author_photo_id,
        public string $author,
        public int $date,
        public array $blocks,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            webpage_id: (int) ($data['webpage_id'] ?? 0),
            author_photo_id: (int) ($data['author_photo_id'] ?? 0),
            author: (string) ($data['author'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
        );
    }
}
