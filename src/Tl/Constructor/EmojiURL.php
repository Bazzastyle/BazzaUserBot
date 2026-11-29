<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An HTTP URL which can be used to automatically log in into translation platform and suggest new
 *     emoji replacements. The URL will be valid for 30 seconds after generation
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiURL.html
 *
 * @param string $url An HTTP URL which can be used to automatically log in into translation
 *     platform and suggest new emoji replacements. The URL will be valid for 30
 *     seconds after generation
 */
final readonly class EmojiURL implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiURL
{
    use ConstructorTrait;

    public const TL = 'emojiURL';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
