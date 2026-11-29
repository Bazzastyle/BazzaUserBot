<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Remove any currently configured theme.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatThemeEmpty.html
 */
final readonly class InputChatThemeEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatTheme
{
    use ConstructorTrait;

    public const TL = 'inputChatThemeEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
