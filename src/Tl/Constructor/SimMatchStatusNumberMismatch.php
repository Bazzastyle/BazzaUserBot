<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * simMatchStatusNumberMismatch attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/simMatchStatusNumberMismatch.html
 */
final readonly class SimMatchStatusNumberMismatch implements \Bazzastyle\BazzaUserBot\Tl\Type\SimMatchStatus
{
    use ConstructorTrait;

    public const TL = 'simMatchStatusNumberMismatch';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
