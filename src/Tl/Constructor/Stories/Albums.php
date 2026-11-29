<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Story albums ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.albums.html
 *
 * @param int $hash Hash to pass to
 *     [stories.getAlbums](https://docs.madelineproto.xyz/API_docs/methods/stories.getAlbums.html)
 *     to avoid returning any results if they haven't changed.
 * @param list<Type\StoryAlbum> $albums The albums.
 */
final readonly class Albums implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Albums
{
    use ConstructorTrait;

    public const TL = 'stories.albums';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $albums,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            albums: Hydrator::list($data['albums'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum::class),
        );
    }
}
