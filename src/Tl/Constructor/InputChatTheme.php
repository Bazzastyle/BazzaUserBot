<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Set an emoji-based chat theme, returned by account.getChatThemes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatTheme.html
 *
 * @param string $emoticon The emoji.
 */
final readonly class InputChatTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatTheme
{
    use ConstructorTrait;

    public const TL = 'inputChatTheme';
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
