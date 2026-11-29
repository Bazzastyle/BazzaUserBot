<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Highscores in a game
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.highScores.html
 *
 * @param list<Type\HighScore> $scores Highscores
 * @param list<Type\User> $users Users, associated to the highscores
 */
final readonly class HighScores implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HighScores
{
    use ConstructorTrait;

    public const TL = 'messages.highScores';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $scores,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            scores: Hydrator::list($data['scores'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\HighScore::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
