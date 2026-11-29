<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Map.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaGeoPoint.html
 *
 * @param Type\InputGeoPoint $geo_point GeoPoint
 */
final readonly class InputMediaGeoPoint implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaGeoPoint';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo_point,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
        );
    }
}
