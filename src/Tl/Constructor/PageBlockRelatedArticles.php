<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Related articles
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockRelatedArticles.html
 *
 * @param Type\RichText $title Title
 * @param list<Type\PageRelatedArticle> $articles Related articles
 */
final readonly class PageBlockRelatedArticles implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockRelatedArticles';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $title,
        public array $articles,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            articles: Hydrator::list($data['articles'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageRelatedArticle::class),
        );
    }
}
