<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Emoji language
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiLanguage.html
 *
 * @param string $lang_code Language code
 */
final readonly class EmojiLanguage implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiLanguage
{
    use ConstructorTrait;

    public const TL = 'emojiLanguage';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $lang_code,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            lang_code: (string) ($data['lang_code'] ?? ''),
        );
    }
}
