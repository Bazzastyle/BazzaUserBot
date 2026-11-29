<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * pageBlockBlockquoteBlocks attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockBlockquoteBlocks.html
 *
 * @param list<Type\PageBlock> $blocks
 * @param Type\RichText $caption
 * @param bool $collapsed
 */
final readonly class PageBlockBlockquoteBlocks implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockBlockquoteBlocks';
    public const FLAG_TRUE = ['collapsed'];

    public function __construct(
        public array $blocks,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $caption,
        public bool $collapsed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            collapsed: (bool) ($data['collapsed'] ?? false),
        );
    }
}
