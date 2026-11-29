<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inlineButtonTypeBuy attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineButtonTypeBuy.html
 */
final readonly class InlineButtonTypeBuy implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inlineButtonTypeBuy';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
