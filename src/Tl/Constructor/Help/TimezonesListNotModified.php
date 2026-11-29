<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The timezone list has not changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.timezonesListNotModified.html
 */
final readonly class TimezonesListNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\TimezonesList
{
    use ConstructorTrait;

    public const TL = 'help.timezonesListNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
