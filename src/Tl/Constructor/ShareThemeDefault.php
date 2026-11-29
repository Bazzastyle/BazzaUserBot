<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * shareThemeDefault attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/shareThemeDefault.html
 */
final readonly class ShareThemeDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme
{
    use ConstructorTrait;

    public const TL = 'shareThemeDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
