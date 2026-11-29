<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Geolocation
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageMediaGeo.html
 *
 * @param Type\InputGeoPoint $geo_point Geolocation
 * @param int|null $heading For [live locations](https://core.telegram.org/api/live-location), a
 *     direction in which the location moves, in degrees; 1-360
 * @param int|null $period Validity period
 * @param int|null $proximity_notification_radius For [live
 *     locations](https://core.telegram.org/api/live-location),
 *     a maximum distance to another chat member for
 *     proximity alerts, in meters (0-100000)
 * @param Type\ReplyMarkup|null $reply_markup Reply markup for bot/inline keyboards
 */
final readonly class InputBotInlineMessageMediaGeo implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageMediaGeo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo_point,
        public ?int $heading = null,
        public ?int $period = null,
        public ?int $proximity_notification_radius = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo_point: Hydrator::object($data['geo_point'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
            heading: isset($data['heading']) ? (int) $data['heading'] : null,
            period: isset($data['period']) ? (int) $data['period'] : null,
            proximity_notification_radius: isset($data['proximity_notification_radius']) ? (int) $data['proximity_notification_radius'] : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
