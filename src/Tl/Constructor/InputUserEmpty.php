<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor, does not define a user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputUserEmpty.html
 */
final readonly class InputUserEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\InputUser
{
    use ConstructorTrait;

    public const TL = 'inputUserEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
