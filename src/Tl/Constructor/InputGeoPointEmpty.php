<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty GeoPoint constructor.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGeoPointEmpty.html
 */
final readonly class InputGeoPointEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint
{
    use ConstructorTrait;

    public const TL = 'inputGeoPointEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
