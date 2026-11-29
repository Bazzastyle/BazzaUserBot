<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Coordinates and size of a clickable rectangular area on top of a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaCoordinates.html
 *
 * @param float $x The abscissa of the rectangle's center, as a percentage of the media width
 *     (0-100).
 * @param float $y The ordinate of the rectangle's center, as a percentage of the media height
 *     (0-100).
 * @param float $w The width of the rectangle, as a percentage of the media width (0-100).
 * @param float $h The height of the rectangle, as a percentage of the media height (0-100).
 * @param float $rotation Clockwise rotation angle of the rectangle, in degrees (0-360).
 * @param float|null $radius The radius of the rectangle corner rounding, as a percentage of the
 *     media width.
 */
final readonly class MediaAreaCoordinates implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates
{
    use ConstructorTrait;

    public const TL = 'mediaAreaCoordinates';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $x,
        public float $y,
        public float $w,
        public float $h,
        public float $rotation,
        public ?float $radius = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            x: (float) ($data['x'] ?? 0),
            y: (float) ($data['y'] ?? 0),
            w: (float) ($data['w'] ?? 0),
            h: (float) ($data['h'] ?? 0),
            rotation: (float) ($data['rotation'] ?? 0),
            radius: isset($data['radius']) ? (float) $data['radius'] : null,
        );
    }
}
