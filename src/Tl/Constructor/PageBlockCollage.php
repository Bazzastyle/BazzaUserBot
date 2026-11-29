<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Collage of media
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockCollage.html
 *
 * @param list<Type\PageBlock> $items Media elements
 * @param Type\PageCaption $caption Caption
 */
final readonly class PageBlockCollage implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockCollage';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $items,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
        );
    }
}
