<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateBotProfileWidget attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotProfileWidget.html
 *
 * @param int $bot_id
 * @param Type\BotProfileWidget|null $widget
 */
final readonly class UpdateBotProfileWidget implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotProfileWidget';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotProfileWidget $widget = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            widget: isset($data['widget']) ? Hydrator::object($data['widget'], \Bazzastyle\BazzaUserBot\Tl\Type\BotProfileWidget::class) : null,
        );
    }
}
