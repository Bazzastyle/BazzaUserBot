<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A collapsible details block
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockDetails.html
 *
 * @param list<Type\PageBlock> $blocks Block contents
 * @param Type\RichText $title Always visible heading for the block
 * @param bool $open Whether the block is open by default
 */
final readonly class PageBlockDetails implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockDetails';
    public const FLAG_TRUE = ['open'];

    public function __construct(
        public array $blocks,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $title,
        public bool $open = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            open: (bool) ($data['open'] ?? false),
        );
    }
}
