<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The preview of the webpage hasn't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageNotModified.html
 *
 * @param int|null $cached_page_views Page view count
 */
final readonly class WebPageNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPage
{
    use ConstructorTrait;

    public const TL = 'webPageNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $cached_page_views = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            cached_page_views: isset($data['cached_page_views']) ? (int) $data['cached_page_views'] : null,
        );
    }
}
