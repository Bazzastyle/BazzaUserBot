<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a gift collection » for a webPage preview of a gift collection » (the
 *     webPage will have a type of telegram_collection).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeStarGiftCollection.html
 *
 * @param list<Type\Document> $icons Gifts in the collection.
 */
final readonly class WebPageAttributeStarGiftCollection implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeStarGiftCollection';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $icons,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            icons: Hydrator::list($data['icons'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
