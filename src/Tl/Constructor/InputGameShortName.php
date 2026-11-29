<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Game by short name
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGameShortName.html
 *
 * @param Type\InputUser $bot_id The bot that provides the game
 * @param string $short_name The game's short name, usually obtained from a [game link
 *     »](https://core.telegram.org/api/links#game-links)
 */
final readonly class InputGameShortName implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGame
{
    use ConstructorTrait;

    public const TL = 'inputGameShortName';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $bot_id,
        public string $short_name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: Hydrator::object($data['bot_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            short_name: (string) ($data['short_name'] ?? ''),
        );
    }
}
