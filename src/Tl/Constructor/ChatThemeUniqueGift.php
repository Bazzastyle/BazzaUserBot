<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A chat theme based on a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatThemeUniqueGift.html
 *
 * @param Type\StarGift $gift The owned collectible gift on which this theme is based, as a
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html)
 *     constructor.
 * @param list<Type\ThemeSettings> $theme_settings Theme settings.
 */
final readonly class ChatThemeUniqueGift implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme
{
    use ConstructorTrait;

    public const TL = 'chatThemeUniqueGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public array $theme_settings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            theme_settings: Hydrator::list($data['theme_settings'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ThemeSettings::class),
        );
    }
}
