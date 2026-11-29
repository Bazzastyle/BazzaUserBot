<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateInlineBotWidgetQuery attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateInlineBotWidgetQuery.html
 *
 * @param int $query_id
 * @param Type\WidgetQueryType $query_type
 * @param int $user_id
 * @param Type\InputBotInlineMessageID $inline_message_id
 * @param int $chat_instance
 * @param string $chat_type
 * @param string $data
 * @param int|null $widget_id
 * @param Type\Wallet\Card|null $wallet_card
 */
final readonly class UpdateInlineBotWidgetQuery implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateInlineBotWidgetQuery';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType $query_type,
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID $inline_message_id,
        public int $chat_instance,
        public string $chat_type,
        public string $data,
        public ?int $widget_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card $wallet_card = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
            query_type: Hydrator::object($data['query_type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType::class),
            user_id: (int) ($data['user_id'] ?? 0),
            inline_message_id: Hydrator::object($data['inline_message_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID::class),
            chat_instance: (int) ($data['chat_instance'] ?? 0),
            chat_type: (string) ($data['chat_type'] ?? ''),
            data: (string) ($data['data'] ?? ''),
            widget_id: isset($data['widget_id']) ? (int) $data['widget_id'] : null,
            wallet_card: isset($data['wallet_card']) ? Hydrator::object($data['wallet_card'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card::class) : null,
        );
    }
}
