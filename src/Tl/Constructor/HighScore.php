<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Game highscore
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/highScore.html
 *
 * @param int $pos Position in highscore list
 * @param int $user_id User ID
 * @param int $score Score
 */
final readonly class HighScore implements \Bazzastyle\BazzaUserBot\Tl\Type\HighScore
{
    use ConstructorTrait;

    public const TL = 'highScore';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pos,
        public int $user_id,
        public int $score,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pos: (int) ($data['pos'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            score: (int) ($data['score'] ?? 0),
        );
    }
}
