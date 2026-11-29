<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A chat theme
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatTheme.html
 *
 * @param string $emoticon The emoji identifying the chat theme.
 */
final readonly class ChatTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme
{
    use ConstructorTrait;

    public const TL = 'chatTheme';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $emoticon,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoticon: (string) ($data['emoticon'] ?? ''),
        );
    }
}
