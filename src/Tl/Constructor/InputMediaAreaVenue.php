<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a location tag attached to a story, with additional venue information.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaAreaVenue.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The size and location of the media area
 *     corresponding to the location sticker on top of the
 *     story media.
 * @param int $query_id The `query_id` from
 *     [messages.botResults](https://docs.madelineproto.xyz/API_docs/constructors/messages.botResults.html),
 *     see [here »](https://core.telegram.org/api/stories#media-areas) for more
 *     info.
 * @param string $result_id The `id` of the chosen result, see [here
 *     »](https://core.telegram.org/api/stories#media-areas) for more info.
 */
final readonly class InputMediaAreaVenue implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'inputMediaAreaVenue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public int $query_id,
        public string $result_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            query_id: (int) ($data['query_id'] ?? 0),
            result_id: (string) ($data['result_id'] ?? ''),
        );
    }
}
