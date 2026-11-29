<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * pageBlockButtonRow attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockButtonRow.html
 *
 * @param list<Type\PageButton> $buttons
 * @param bool $align_left
 * @param bool $align_center
 * @param bool $align_right
 */
final readonly class PageBlockButtonRow implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockButtonRow';
    public const FLAG_TRUE = ['align_left', 'align_center', 'align_right'];

    public function __construct(
        public array $buttons,
        public bool $align_left = false,
        public bool $align_center = false,
        public bool $align_right = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            buttons: Hydrator::list($data['buttons'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageButton::class),
            align_left: (bool) ($data['align_left'] ?? false),
            align_center: (bool) ($data['align_center'] ?? false),
            align_right: (bool) ($data['align_right'] ?? false),
        );
    }
}
