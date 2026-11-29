<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Address
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeAddress.html
 */
final readonly class SecureValueTypeAddress implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType
{
    use ConstructorTrait;

    public const TL = 'secureValueTypeAddress';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
