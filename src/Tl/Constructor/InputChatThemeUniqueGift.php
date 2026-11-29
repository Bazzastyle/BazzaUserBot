<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Set a theme based on an owned collectible gift », returned by account.getUniqueGiftChatThemes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatThemeUniqueGift.html
 *
 * @param string $slug The slug from
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html).`slug`.
 */
final readonly class InputChatThemeUniqueGift implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatTheme
{
    use ConstructorTrait;

    public const TL = 'inputChatThemeUniqueGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
