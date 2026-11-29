<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Points to a collectible gift obtained from a collectible gift link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftSlug.html
 *
 * @param string $slug Slug from the link.
 */
final readonly class InputSavedStarGiftSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift
{
    use ConstructorTrait;

    public const TL = 'inputSavedStarGiftSlug';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
