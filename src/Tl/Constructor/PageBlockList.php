<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Unordered list of IV blocks
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockList.html
 *
 * @param list<Type\PageListItem> $items List of blocks in an IV page
 */
final readonly class PageBlockList implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockList';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $items,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageListItem::class),
        );
    }
}
