<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputBotInlineMessageWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageWidget.html
 *
 * @param int $width
 * @param int $height
 * @param string $html
 * @param string $message
 * @param bool $allow_queries
 * @param bool $shared_widget
 * @param bool $invert_media
 * @param string|null $public_data
 * @param string|null $chat_data
 * @param Type\ReplyMarkup|null $reply_markup
 * @param list<Type\MessageEntity>|null $entities
 */
final readonly class InputBotInlineMessageWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageWidget';
    public const FLAG_TRUE = ['allow_queries', 'shared_widget', 'invert_media'];

    public function __construct(
        public int $width,
        public int $height,
        public string $html,
        public string $message,
        public bool $allow_queries = false,
        public bool $shared_widget = false,
        public bool $invert_media = false,
        public ?string $public_data = null,
        public ?string $chat_data = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
        public ?array $entities = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            width: (int) ($data['width'] ?? 0),
            height: (int) ($data['height'] ?? 0),
            html: (string) ($data['html'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            allow_queries: (bool) ($data['allow_queries'] ?? false),
            shared_widget: (bool) ($data['shared_widget'] ?? false),
            invert_media: (bool) ($data['invert_media'] ?? false),
            public_data: isset($data['public_data']) ? (string) $data['public_data'] : null,
            chat_data: isset($data['chat_data']) ? (string) $data['chat_data'] : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
        );
    }
}
