<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates the total number of gifts that have the specified attribute.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeCounter.html
 *
 * @param Type\StarGiftAttributeId $attribute The attribute (just the ID, without the attribute
 *     itself).
 * @param int $count Total number of gifts with this attribute.
 */
final readonly class StarGiftAttributeCounter implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeCounter
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeCounter';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeId $attribute,
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            attribute: Hydrator::object($data['attribute'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeId::class),
            count: (int) ($data['count'] ?? 0),
        );
    }
}
