<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Related article
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageRelatedArticle.html
 *
 * @param string $url URL of article
 * @param int $webpage_id Webpage ID of generated IV preview
 * @param string|null $title Title
 * @param string|null $description Description
 * @param int|null $photo_id ID of preview photo
 * @param string|null $author Author name
 * @param int|null $published_date Date of publication
 */
final readonly class PageRelatedArticle implements \Bazzastyle\BazzaUserBot\Tl\Type\PageRelatedArticle
{
    use ConstructorTrait;

    public const TL = 'pageRelatedArticle';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $webpage_id,
        public ?string $title = null,
        public ?string $description = null,
        public ?int $photo_id = null,
        public ?string $author = null,
        public ?int $published_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            webpage_id: (int) ($data['webpage_id'] ?? 0),
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            photo_id: isset($data['photo_id']) ? (int) $data['photo_id'] : null,
            author: isset($data['author']) ? (string) $data['author'] : null,
            published_date: isset($data['published_date']) ? (int) $data['published_date'] : null,
        );
    }
}
