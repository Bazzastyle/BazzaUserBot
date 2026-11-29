<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A service message for the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateServiceNotification.html
 *
 * @param string $type String, identical in format and contents to the
 *     [**type**](https://core.telegram.org/api/errors#error-type) field in API
 *     errors. Describes type of service message. It is acceptable to ignore
 *     repeated messages of the same **type** within a short period of time (15
 *     minutes).
 * @param string $message Message text
 * @param Type\MessageMedia $media Media content (optional)
 * @param list<Type\MessageEntity> $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param bool $popup If set, the message must be displayed in a popup.
 * @param bool $invert_media If set, any eventual webpage preview will be shown on top of the
 *     message instead of at the bottom.
 * @param int|null $inbox_date When was the notification received The message must also be stored
 *     locally as part of the message history with the user id `777000`
 *     (Telegram Notifications).
 */
final readonly class UpdateServiceNotification implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateServiceNotification';
    public const FLAG_TRUE = ['popup', 'invert_media'];

    public function __construct(
        public string $type,
        public string $message,
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media,
        public array $entities,
        public bool $popup = false,
        public bool $invert_media = false,
        public ?int $inbox_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class),
            entities: Hydrator::list($data['entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
            popup: (bool) ($data['popup'] ?? false),
            invert_media: (bool) ($data['invert_media'] ?? false),
            inbox_date: isset($data['inbox_date']) ? (int) $data['inbox_date'] : null,
        );
    }
}
