<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateBotProfileWidgetData attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotProfileWidgetData.html
 *
 * @param int $bot_id
 * @param string $chat_data
 */
final readonly class UpdateBotProfileWidgetData implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotProfileWidgetData';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public string $chat_data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            chat_data: (string) ($data['chat_data'] ?? ''),
        );
    }
}
