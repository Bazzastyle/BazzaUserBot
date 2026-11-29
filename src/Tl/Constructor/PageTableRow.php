<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Table row
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageTableRow.html
 *
 * @param list<Type\PageTableCell> $cells Table cells
 */
final readonly class PageTableRow implements \Bazzastyle\BazzaUserBot\Tl\Type\PageTableRow
{
    use ConstructorTrait;

    public const TL = 'pageTableRow';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $cells,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            cells: Hydrator::list($data['cells'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageTableCell::class),
        );
    }
}
