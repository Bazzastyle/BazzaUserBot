<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new saved gifs were found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedGifsNotModified.html
 */
final readonly class SavedGifsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedGifs
{
    use ConstructorTrait;

    public const TL = 'messages.savedGifsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
