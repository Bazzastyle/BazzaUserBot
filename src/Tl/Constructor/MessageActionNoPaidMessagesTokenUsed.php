<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionNoPaidMessagesTokenUsed attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionNoPaidMessagesTokenUsed.html
 */
final readonly class MessageActionNoPaidMessagesTokenUsed implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionNoPaidMessagesTokenUsed';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
