<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send a venue
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineMessageMediaVenue.html
 *
 * @param Type\GeoPoint $geo Geolocation of venue
 * @param string $title Venue name
 * @param string $address Address
 * @param string $provider Venue provider: currently only "foursquare" and "gplaces" (Google Places)
 *     need to be supported
 * @param string $venue_id Venue ID in the provider's database
 * @param string $venue_type Venue type in the provider's database
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class BotInlineMessageMediaVenue implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'botInlineMessageMediaVenue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo,
        public string $title,
        public string $address,
        public string $provider,
        public string $venue_id,
        public string $venue_type,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo: Hydrator::object($data['geo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class),
            title: (string) ($data['title'] ?? ''),
            address: (string) ($data['address'] ?? ''),
            provider: (string) ($data['provider'] ?? ''),
            venue_id: (string) ($data['venue_id'] ?? ''),
            venue_type: (string) ($data['venue_type'] ?? ''),
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
