<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a weather widget ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaWeather.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The size and location of the media area
 *     corresponding to the widget on top of the story
 *     media.
 * @param string $emoji Weather emoji, should be rendered as an [animated
 *     emoji](https://core.telegram.org/api/animated-emojis).
 * @param float $temperature_c Temperature in degrees Celsius.
 * @param int $color ARGB background color.
 */
final readonly class MediaAreaWeather implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'mediaAreaWeather';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public string $emoji,
        public float $temperature_c,
        public int $color,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            emoji: (string) ($data['emoji'] ?? ''),
            temperature_c: (float) ($data['temperature_c'] ?? 0),
            color: (int) ($data['color'] ?? 0),
        );
    }
}
