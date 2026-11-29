<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Ordered list of text items
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageListOrderedItemText.html
 *
 * @param Type\RichText $text Text
 * @param bool $checkbox
 * @param bool $checked
 * @param string|null $num Number of element within ordered list
 * @param int|null $value
 * @param string|null $type
 */
final readonly class PageListOrderedItemText implements \Bazzastyle\BazzaUserBot\Tl\Type\PageListOrderedItem
{
    use ConstructorTrait;

    public const TL = 'pageListOrderedItemText';
    public const FLAG_TRUE = ['checkbox', 'checked'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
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
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            checkbox: (bool) ($data['checkbox'] ?? false),
            checked: (bool) ($data['checked'] ?? false),
            num: isset($data['num']) ? (string) $data['num'] : null,
            value: isset($data['value']) ? (int) $data['value'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
        );
    }
}
