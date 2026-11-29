<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Dice-based animated sticker
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaDice.html
 *
 * @param int $value [Dice value](https://core.telegram.org/api/dice)
 * @param string $emoticon The emoji, for now 🏀, 🎲 and 🎯 are supported
 * @param Type\Messages\EmojiGameOutcome|null $game_outcome
 */
final readonly class MessageMediaDice implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaDice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $value,
        public string $emoticon,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameOutcome $game_outcome = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            value: (int) ($data['value'] ?? 0),
            emoticon: (string) ($data['emoticon'] ?? ''),
            game_outcome: isset($data['game_outcome']) ? Hydrator::object($data['game_outcome'], \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameOutcome::class) : null,
        );
    }
}
