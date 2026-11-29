<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of reaction tag » names assigned by the user hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedReactionTagsNotModified.html
 */
final readonly class SavedReactionTagsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedReactionTags
{
    use ConstructorTrait;

    public const TL = 'messages.savedReactionTagsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
