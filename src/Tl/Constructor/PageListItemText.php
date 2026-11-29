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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageListItemText.html
 *
 * @param Type\RichText $text Text
 * @param bool $checkbox
 * @param bool $checked
 */
final readonly class PageListItemText implements \Bazzastyle\BazzaUserBot\Tl\Type\PageListItem
{
    use ConstructorTrait;

    public const TL = 'pageListItemText';
    public const FLAG_TRUE = ['checkbox', 'checked'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public bool $checkbox = false,
        public bool $checked = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            checkbox: (bool) ($data['checkbox'] ?? false),
            checked: (bool) ($data['checked'] ?? false),
        );
    }
}
