<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No emoji status is set
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiStatusEmpty.html
 */
final readonly class EmojiStatusEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus
{
    use ConstructorTrait;

    public const TL = 'emojiStatusEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
