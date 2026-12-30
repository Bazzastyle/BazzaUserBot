<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * simMatchStatusUnsupported attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/simMatchStatusUnsupported.html
 */
final readonly class SimMatchStatusUnsupported implements \Bazzastyle\BazzaUserBot\Tl\Type\SimMatchStatus
{
    use ConstructorTrait;

    public const TL = 'simMatchStatusUnsupported';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
