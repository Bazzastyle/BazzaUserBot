<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * botInlineMessageRichMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineMessageRichMessage.html
 *
 * @param Type\RichMessage $rich_message
 * @param Type\ReplyMarkup|null $reply_markup
 */
final readonly class BotInlineMessageRichMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'botInlineMessageRichMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage $rich_message,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rich_message: Hydrator::object($data['rich_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class),
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
