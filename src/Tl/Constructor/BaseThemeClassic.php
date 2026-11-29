<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Classic theme
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/baseThemeClassic.html
 */
final readonly class BaseThemeClassic implements \Bazzastyle\BazzaUserBot\Tl\Type\BaseTheme
{
    use ConstructorTrait;

    public const TL = 'baseThemeClassic';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
