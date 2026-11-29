<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A page cover
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockCover.html
 *
 * @param Type\PageBlock $cover Cover
 */
final readonly class PageBlockCover implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockCover';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock $cover,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            cover: Hydrator::object($data['cover'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
        );
    }
}
