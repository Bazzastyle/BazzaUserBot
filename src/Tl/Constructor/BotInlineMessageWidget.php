<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * botInlineMessageWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineMessageWidget.html
 *
 * @param int $width
 * @param int $height
 * @param string $payload
 * @param string $message
 * @param bool $invert_media
 * @param string|null $public_data
 * @param int|null $public_data_hash
 * @param string|null $chat_data
 * @param Type\ReplyMarkup|null $reply_markup
 * @param int|null $widget_id
 * @param list<Type\MessageEntity>|null $entities
 */
final readonly class BotInlineMessageWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'botInlineMessageWidget';
    public const FLAG_TRUE = ['invert_media'];

    public function __construct(
        public int $width,
        public int $height,
        public string $payload,
        public string $message,
        public bool $invert_media = false,
        public ?string $public_data = null,
        public ?int $public_data_hash = null,
        public ?string $chat_data = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
        public ?int $widget_id = null,
        public ?array $entities = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            width: (int) ($data['width'] ?? 0),
            height: (int) ($data['height'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            invert_media: (bool) ($data['invert_media'] ?? false),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            public_data_hash: isset($data['public_data_hash']) ? (int) $data['public_data_hash'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
            widget_id: isset($data['widget_id']) ? (int) $data['widget_id'] : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
        );
    }
}
