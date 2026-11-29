<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * buttonTypeRequestPhone attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/buttonTypeRequestPhone.html
 */
final readonly class ButtonTypeRequestPhone implements \Bazzastyle\BazzaUserBot\Tl\Type\ButtonType
{
    use ConstructorTrait;

    public const TL = 'buttonTypeRequestPhone';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
