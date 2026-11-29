<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of reaction tag » names assigned by the user has changed and should be refetched using
 *     messages.getSavedReactionTags ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSavedReactionTags.html
 */
final readonly class UpdateSavedReactionTags implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSavedReactionTags';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
