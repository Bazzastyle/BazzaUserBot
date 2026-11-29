<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Unknown KDF algo (most likely the client has to be updated)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/securePasswordKdfAlgoUnknown.html
 */
final readonly class SecurePasswordKdfAlgoUnknown implements \Bazzastyle\BazzaUserBot\Tl\Type\SecurePasswordKdfAlgo
{
    use ConstructorTrait;

    public const TL = 'securePasswordKdfAlgoUnknown';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
