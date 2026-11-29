<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Details about an accepted authorization request, for more info click here »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/urlAuthResultDefault.html
 */
final readonly class UrlAuthResultDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult
{
    use ConstructorTrait;

    public const TL = 'urlAuthResultDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
