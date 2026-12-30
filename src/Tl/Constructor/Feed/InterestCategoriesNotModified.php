<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.interestCategoriesNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.interestCategoriesNotModified.html
 */
final readonly class InterestCategoriesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategories
{
    use ConstructorTrait;

    public const TL = 'feed.interestCategoriesNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
