<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A media
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageMediaAuto.html
 *
 * @param string $message Caption
 * @param bool $invert_media If set, any eventual webpage preview will be shown on top of the
 *     message instead of at the bottom.
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class InputBotInlineMessageMediaAuto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageMediaAuto';
    public const FLAG_TRUE = ['invert_media'];

    public function __construct(
        public string $message,
        public bool $invert_media = false,
        public ?array $entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            invert_media: (bool) ($data['invert_media'] ?? false),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
