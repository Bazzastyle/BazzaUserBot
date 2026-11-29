<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Saved gifs
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedGifs.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\Document> $gifs List of saved gifs
 */
final readonly class SavedGifs implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedGifs
{
    use ConstructorTrait;

    public const TL = 'messages.savedGifs';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $gifs,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            gifs: Hydrator::list($data['gifs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
