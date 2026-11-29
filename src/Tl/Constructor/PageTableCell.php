<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Table cell
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageTableCell.html
 *
 * @param bool $header Is this element part of the column header
 * @param bool $align_center Horizontally centered block
 * @param bool $align_right Right-aligned block
 * @param bool $valign_middle Vertically centered block
 * @param bool $valign_bottom Block vertically-aligned to the bottom
 * @param Type\RichText|null $text Content
 * @param int|null $colspan For how many columns should this cell extend
 * @param int|null $rowspan For how many rows should this cell extend
 */
final readonly class PageTableCell implements \Bazzastyle\BazzaUserBot\Tl\Type\PageTableCell
{
    use ConstructorTrait;

    public const TL = 'pageTableCell';
    public const FLAG_TRUE = ['header', 'align_center', 'align_right', 'valign_middle', 'valign_bottom'];

    public function __construct(
        public bool $header = false,
        public bool $align_center = false,
        public bool $align_right = false,
        public bool $valign_middle = false,
        public bool $valign_bottom = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RichText $text = null,
        public ?int $colspan = null,
        public ?int $rowspan = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            header: (bool) ($data['header'] ?? false),
            align_center: (bool) ($data['align_center'] ?? false),
            align_right: (bool) ($data['align_right'] ?? false),
            valign_middle: (bool) ($data['valign_middle'] ?? false),
            valign_bottom: (bool) ($data['valign_bottom'] ?? false),
            text: isset($data['text']) ? Hydrator::object($data['text'], \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class) : null,
            colspan: isset($data['colspan']) ? (int) $data['colspan'] : null,
            rowspan: isset($data['rowspan']) ? (int) $data['rowspan'] : null,
        );
    }
}
