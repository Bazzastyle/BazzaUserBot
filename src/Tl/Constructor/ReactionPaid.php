<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a paid Telegram Star reaction ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reactionPaid.html
 */
final readonly class ReactionPaid implements \Bazzastyle\BazzaUserBot\Tl\Type\Reaction
{
    use ConstructorTrait;

    public const TL = 'reactionPaid';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
