<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Aicompose;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * aicompose.tonesNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/aicompose.tonesNotModified.html
 */
final readonly class TonesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones
{
    use ConstructorTrait;

    public const TL = 'aicompose.tonesNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
