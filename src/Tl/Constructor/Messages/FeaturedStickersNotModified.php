<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Featured stickers haven't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.featuredStickersNotModified.html
 *
 * @param int $count Total number of featured stickers
 */
final readonly class FeaturedStickersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers
{
    use ConstructorTrait;

    public const TL = 'messages.featuredStickersNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
        );
    }
}
