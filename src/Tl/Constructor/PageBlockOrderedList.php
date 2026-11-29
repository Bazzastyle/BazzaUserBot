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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockOrderedList.html
 *
 * @param list<Type\PageListOrderedItem> $items List items
 * @param bool $reversed
 * @param int|null $start
 * @param string|null $type
 */
final readonly class PageBlockOrderedList implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockOrderedList';
    public const FLAG_TRUE = ['reversed'];

    public function __construct(
        public array $items,
        public bool $reversed = false,
        public ?int $start = null,
        public ?string $type = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageListOrderedItem::class),
            reversed: (bool) ($data['reversed'] ?? false),
            start: isset($data['start']) ? (int) $data['start'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
        );
    }
}
