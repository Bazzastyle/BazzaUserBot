<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Someone scored in a game
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGameScore.html
 *
 * @param int $game_id Game ID
 * @param int $score Score
 */
final readonly class MessageActionGameScore implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGameScore';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $game_id,
        public int $score,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            game_id: (int) ($data['game_id'] ?? 0),
            score: (int) ($data['score'] ?? 0),
        );
    }
}
