<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A sponsored message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sponsoredMessage.html
 *
 * @param string $random_id Message ID
 * @param string $url Contains the URL to open when the user clicks on the sponsored message.
 * @param string $title Contains the title of the sponsored message.
 * @param string $message Sponsored message
 * @param string $button_text Label of the sponsored message button.
 * @param bool $recommended Whether the message needs to be labeled as "recommended" instead of
 *     "sponsored"
 * @param bool $can_report Whether this message can be [reported as specified here
 *     »](https://core.telegram.org/api/sponsored-messages#reporting-sponsored-messages).
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities) in
 *     `message`.
 * @param Type\Photo|null $photo If set, contains a custom profile photo bubble that should be
 *     displayed for the sponsored message, like for messages sent in
 *     groups.
 * @param Type\MessageMedia|null $media If set, contains some media.
 * @param Type\PeerColor|null $color If set, the sponsored message should use the [message accent
 *     color »](https://core.telegram.org/api/colors) specified in
 *     `color`.
 * @param string|null $sponsor_info If set, contains additional information about the sponsor to be
 *     shown along with the message.
 * @param string|null $additional_info If set, contains additional information about the sponsored
 *     message to be shown along with the message.
 * @param int|null $min_display_duration For [sponsored messages to show on channel videos
 *     »](https://core.telegram.org/api/sponsored-messages#getting-sponsored-video-advertisements),
 *     allow the user to hide the ad only after the specified
 *     amount of seconds.
 * @param int|null $max_display_duration For [sponsored messages to show on channel videos
 *     »](https://core.telegram.org/api/sponsored-messages#getting-sponsored-video-advertisements),
 *     autohide the ad after after the specified amount of
 *     seconds.
 */
final readonly class SponsoredMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredMessage
{
    use ConstructorTrait;

    public const TL = 'sponsoredMessage';
    public const FLAG_TRUE = ['recommended', 'can_report'];

    public function __construct(
        public string $random_id,
        public string $url,
        public string $title,
        public string $message,
        public string $button_text,
        public bool $recommended = false,
        public bool $can_report = false,
        public ?array $entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $color = null,
        public ?string $sponsor_info = null,
        public ?string $additional_info = null,
        public ?int $min_display_duration = null,
        public ?int $max_display_duration = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random_id: (string) ($data['random_id'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            button_text: (string) ($data['button_text'] ?? ''),
            recommended: (bool) ($data['recommended'] ?? false),
            can_report: (bool) ($data['can_report'] ?? false),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            color: isset($data['color']) ? Hydrator::object($data['color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            sponsor_info: isset($data['sponsor_info']) ? (string) $data['sponsor_info'] : null,
            additional_info: isset($data['additional_info']) ? (string) $data['additional_info'] : null,
            min_display_duration: isset($data['min_display_duration']) ? (int) $data['min_display_duration'] : null,
            max_display_duration: isset($data['max_display_duration']) ? (int) $data['max_display_duration'] : null,
        );
    }
}
