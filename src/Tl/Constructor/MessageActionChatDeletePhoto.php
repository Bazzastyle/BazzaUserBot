<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group profile photo removed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatDeletePhoto.html
 */
final readonly class MessageActionChatDeletePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatDeletePhoto';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
