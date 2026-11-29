<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to download a server-generated image with the map preview from a geoPoint, see the webfile
 *     docs for more info ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWebFileGeoPointLocation.html
 *
 * @param Type\InputGeoPoint $geo_point Generated from the `lat`, `long` and `accuracy_radius`
 *     parameters of the
 *     [geoPoint](https://docs.madelineproto.xyz/API_docs/constructors/geoPoint.html)
 * @param int $access_hash Access hash of the
 *     [geoPoint](https://docs.madelineproto.xyz/API_docs/constructors/geoPoint.html)
 * @param int $w Map width in pixels before applying scale; 16-1024
 * @param int $h Map height in pixels before applying scale; 16-1024
 * @param int $zoom Map zoom level; 13-20
 * @param int $scale Map scale; 1-3
 */
final readonly class InputWebFileGeoPointLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWebFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputWebFileGeoPointLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo_point,
        public int $access_hash,
        public int $w,
        public int $h,
        public int $zoom,
        public int $scale,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
            access_hash: (int) ($data['access_hash'] ?? 0),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            zoom: (int) ($data['zoom'] ?? 0),
            scale: (int) ($data['scale'] ?? 0),
        );
    }
}
