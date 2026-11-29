<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Unknown KDF (most likely, the client is outdated and does not support the specified KDF
 *     algorithm)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/passwordKdfAlgoUnknown.html
 */
final readonly class PasswordKdfAlgoUnknown implements \Bazzastyle\BazzaUserBot\Tl\Type\PasswordKdfAlgo
{
    use ConstructorTrait;

    public const TL = 'passwordKdfAlgoUnknown';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
