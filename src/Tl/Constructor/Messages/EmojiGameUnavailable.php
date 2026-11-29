<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.emojiGameUnavailable attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.emojiGameUnavailable.html
 */
final readonly class EmojiGameUnavailable implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo
{
    use ConstructorTrait;

    public const TL = 'messages.emojiGameUnavailable';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
