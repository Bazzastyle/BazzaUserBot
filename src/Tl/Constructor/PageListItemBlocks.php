<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List item
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageListItemBlocks.html
 *
 * @param list<Type\PageBlock> $blocks Blocks
 * @param bool $checkbox
 * @param bool $checked
 */
final readonly class PageListItemBlocks implements \Bazzastyle\BazzaUserBot\Tl\Type\PageListItem
{
    use ConstructorTrait;

    public const TL = 'pageListItemBlocks';
    public const FLAG_TRUE = ['checkbox', 'checked'];

    public function __construct(
        public array $blocks,
        public bool $checkbox = false,
        public bool $checked = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            checkbox: (bool) ($data['checkbox'] ?? false),
            checked: (bool) ($data['checked'] ?? false),
        );
    }
}
