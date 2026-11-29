<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Arctic theme
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/baseThemeArctic.html
 */
final readonly class BaseThemeArctic implements \Bazzastyle\BazzaUserBot\Tl\Type\BaseTheme
{
    use ConstructorTrait;

    public const TL = 'baseThemeArctic';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
