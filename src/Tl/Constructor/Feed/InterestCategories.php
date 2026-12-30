<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.interestCategories attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.interestCategories.html
 *
 * @param list<Type\Feed\InterestCategory> $categories
 * @param list<int> $selected
 */
final readonly class InterestCategories implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategories
{
    use ConstructorTrait;

    public const TL = 'feed.interestCategories';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $categories,
        public array $selected,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            categories: Hydrator::list($data['categories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategory::class),
            selected: (array) Hydrator::deep($data['selected'] ?? []),
        );
    }
}
