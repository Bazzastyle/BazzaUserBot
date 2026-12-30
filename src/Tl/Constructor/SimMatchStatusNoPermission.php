<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * simMatchStatusNoPermission attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/simMatchStatusNoPermission.html
 */
final readonly class SimMatchStatusNoPermission implements \Bazzastyle\BazzaUserBot\Tl\Type\SimMatchStatus
{
    use ConstructorTrait;

    public const TL = 'simMatchStatusNoPermission';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
