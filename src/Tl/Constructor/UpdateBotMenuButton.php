<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The menu button behavior for the specified bot has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotMenuButton.html
 *
 * @param int $bot_id Bot ID
 * @param Type\BotMenuButton $button New menu button
 */
final readonly class UpdateBotMenuButton implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotMenuButton';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton $button,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            button: Hydrator::object($data['button'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton::class),
        );
    }
}
