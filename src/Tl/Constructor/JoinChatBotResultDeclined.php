<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * joinChatBotResultDeclined attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/joinChatBotResultDeclined.html
 */
final readonly class JoinChatBotResultDeclined implements \Bazzastyle\BazzaUserBot\Tl\Type\JoinChatBotResult
{
    use ConstructorTrait;

    public const TL = 'joinChatBotResultDeclined';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
