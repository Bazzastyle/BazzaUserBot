<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Ordered list of IV blocks
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageListOrderedItemBlocks.html
 *
 * @param list<Type\PageBlock> $blocks Item contents
 * @param bool $checkbox
 * @param bool $checked
 * @param string|null $num Number of element within ordered list
 * @param int|null $value
 * @param string|null $type
 */
final readonly class PageListOrderedItemBlocks implements \Bazzastyle\BazzaUserBot\Tl\Type\PageListOrderedItem
{
    use ConstructorTrait;

    public const TL = 'pageListOrderedItemBlocks';
    public const FLAG_TRUE = ['checkbox', 'checked'];

    public function __construct(
        public array $blocks,
        public bool $checkbox = false,
        public bool $checked = false,
        public ?string $num = null,
        public ?int $value = null,
        public ?string $type = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            checkbox: (bool) ($data['checkbox'] ?? false),
            checked: (bool) ($data['checked'] ?? false),
            num: isset($data['num']) ? (string) $data['num'] : null,
            value: isset($data['value']) ? (int) $data['value'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
        );
    }
}
