<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies options that will be used to generate the link preview for the message, or even a
 *     standalone link preview without an attached message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageMediaWebPage.html
 *
 * @param string $message The message, can be empty.
 * @param string $url The URL to use for the link preview.
 * @param bool $invert_media If set, any eventual webpage preview will be shown on top of the
 *     message instead of at the bottom.
 * @param bool $force_large_media If set, specifies that a large media preview should be used.
 * @param bool $force_small_media If set, specifies that a small media preview should be used.
 * @param bool $optional If **not** set, a `WEBPAGE_NOT_FOUND` RPC error will be emitted if a
 *     webpage preview cannot be generated for the specified `url`; otherwise, no
 *     error will be emitted (unless the provided message is also empty, in which
 *     case a `MESSAGE_EMPTY` will be emitted, instead).
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class InputBotInlineMessageMediaWebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageMediaWebPage';
    public const FLAG_TRUE = ['invert_media', 'force_large_media', 'force_small_media', 'optional'];

    public function __construct(
        public string $message,
        public string $url,
        public bool $invert_media = false,
        public bool $force_large_media = false,
        public bool $force_small_media = false,
        public bool $optional = false,
        public ?array $entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            invert_media: (bool) ($data['invert_media'] ?? false),
            force_large_media: (bool) ($data['force_large_media'] ?? false),
            force_small_media: (bool) ($data['force_small_media'] ?? false),
            optional: (bool) ($data['optional'] ?? false),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
