<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The story album list » hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.albumsNotModified.html
 */
final readonly class AlbumsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Albums
{
    use ConstructorTrait;

    public const TL = 'stories.albumsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
