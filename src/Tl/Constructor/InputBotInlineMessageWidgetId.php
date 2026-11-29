<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputBotInlineMessageWidgetId attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageWidgetId.html
 *
 * @param int $widget_id
 * @param string $message
 * @param bool $invert_media
 * @param string|null $chat_data
 * @param Type\ReplyMarkup|null $reply_markup
 * @param list<Type\MessageEntity>|null $entities
 */
final readonly class InputBotInlineMessageWidgetId implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageWidgetId';
    public const FLAG_TRUE = ['invert_media'];

    public function __construct(
        public int $widget_id,
        public string $message,
        public bool $invert_media = false,
        public ?string $chat_data = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
        public ?array $entities = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            widget_id: (int) ($data['widget_id'] ?? 0),
            message: (string) ($data['message'] ?? ''),
            invert_media: (bool) ($data['invert_media'] ?? false),
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
        );
    }
}
