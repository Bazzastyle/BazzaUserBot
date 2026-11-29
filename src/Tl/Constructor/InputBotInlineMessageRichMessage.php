<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputBotInlineMessageRichMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageRichMessage.html
 *
 * @param Type\InputRichMessage $rich_message
 * @param Type\ReplyMarkup|null $reply_markup
 */
final readonly class InputBotInlineMessageRichMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageRichMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage $rich_message,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rich_message: Hydrator::object($data['rich_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage::class),
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
