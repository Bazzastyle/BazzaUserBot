<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.emojiGameDiceInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.emojiGameDiceInfo.html
 *
 * @param string $game_hash
 * @param int $prev_stake
 * @param int $current_streak
 * @param list<int> $params
 * @param int|null $plays_left
 */
final readonly class EmojiGameDiceInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo
{
    use ConstructorTrait;

    public const TL = 'messages.emojiGameDiceInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $game_hash,
        public int $prev_stake,
        public int $current_streak,
        public array $params,
        public ?int $plays_left = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            game_hash: (string) ($data['game_hash'] ?? ''),
            prev_stake: (int) ($data['prev_stake'] ?? 0),
            current_streak: (int) ($data['current_streak'] ?? 0),
            params: (array) Hydrator::deep($data['params'] ?? []),
            plays_left: isset($data['plays_left']) ? (int) $data['plays_left'] : null,
        );
    }
}
