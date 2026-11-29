<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputStarGiftAuctionSlug attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStarGiftAuctionSlug.html
 *
 * @param string $slug
 */
final readonly class InputStarGiftAuctionSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStarGiftAuction
{
    use ConstructorTrait;

    public const TL = 'inputStarGiftAuctionSlug';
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
