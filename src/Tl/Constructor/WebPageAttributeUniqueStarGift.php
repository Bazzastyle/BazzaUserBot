<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about collectible gift » for a webPage preview of a collectible gift » (the
 *     webPage will have a type of telegram_nft).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeUniqueStarGift.html
 *
 * @param Type\StarGift $gift The
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html)
 *     constructor.
 */
final readonly class WebPageAttributeUniqueStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeUniqueStarGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
        );
    }
}
