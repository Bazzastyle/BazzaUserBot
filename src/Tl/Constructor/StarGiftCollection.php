<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a star gift collection ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftCollection.html
 *
 * @param int $collection_id The ID of the collection.
 * @param string $title Title of the collection.
 * @param int $gifts_count Number of gifts in the collection.
 * @param int $hash Field to use **instead of `collection_id`** when generating the hash to pass to
 *     [payments.getStarGiftCollections](https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftCollections.html).
 * @param Type\Document|null $icon Optional icon for the collection, taken from the first gift in
 *     the collection.
 */
final readonly class StarGiftCollection implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection
{
    use ConstructorTrait;

    public const TL = 'starGiftCollection';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $collection_id,
        public string $title,
        public int $gifts_count,
        public int $hash,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $icon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collection_id: (int) ($data['collection_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            gifts_count: (int) ($data['gifts_count'] ?? 0),
            hash: (int) ($data['hash'] ?? 0),
            icon: isset($data['icon']) ? Hydrator::object($data['icon'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
