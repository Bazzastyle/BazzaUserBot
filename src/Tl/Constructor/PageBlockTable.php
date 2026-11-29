<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Table
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockTable.html
 *
 * @param Type\RichText $title Title
 * @param list<Type\PageTableRow> $rows Table rows
 * @param bool $bordered Does the table have a visible border?
 * @param bool $striped Is the table striped?
 * @param bool $compact
 */
final readonly class PageBlockTable implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockTable';
    public const FLAG_TRUE = ['bordered', 'striped', 'compact'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $title,
        public array $rows,
        public bool $bordered = false,
        public bool $striped = false,
        public bool $compact = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            rows: Hydrator::list($data['rows'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageTableRow::class),
            bordered: (bool) ($data['bordered'] ?? false),
            striped: (bool) ($data['striped'] ?? false),
            compact: (bool) ($data['compact'] ?? false),
        );
    }
}
