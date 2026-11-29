<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The chat theme was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatTheme.html
 *
 * @param Type\ChatTheme $theme The new chat theme.
 */
final readonly class MessageActionSetChatTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSetChatTheme';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme $theme,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            theme: Hydrator::object($data['theme'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme::class),
        );
    }
}
