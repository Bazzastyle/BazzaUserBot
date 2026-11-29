<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/geoPointEmpty.html
 */
final readonly class GeoPointEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint
{
    use ConstructorTrait;

    public const TL = 'geoPointEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
