<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a list of custom emojis.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiList.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<int> $document_id Custom emoji IDs
 */
final readonly class EmojiList implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
{
    use ConstructorTrait;

    public const TL = 'emojiList';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $document_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            document_id: (array) Hydrator::deep($data['document_id'] ?? []),
        );
    }
}
