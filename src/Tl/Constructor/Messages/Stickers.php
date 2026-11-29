<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Found stickers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.stickers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\Document> $stickers Stickers
 */
final readonly class Stickers implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Stickers
{
    use ConstructorTrait;

    public const TL = 'messages.stickers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $stickers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            stickers: Hydrator::list($data['stickers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
