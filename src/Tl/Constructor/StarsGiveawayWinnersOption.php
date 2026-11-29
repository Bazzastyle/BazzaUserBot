<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Allowed options for the number of giveaway winners.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsGiveawayWinnersOption.html
 *
 * @param int $users The number of users that will be randomly chosen as winners.
 * @param int $per_user_stars The number of [Telegram Stars](https://core.telegram.org/api/stars)
 *     each winner will receive.
 * @param bool $default If set, this option must be pre-selected by default in the option list.
 */
final readonly class StarsGiveawayWinnersOption implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsGiveawayWinnersOption
{
    use ConstructorTrait;

    public const TL = 'starsGiveawayWinnersOption';
    public const FLAG_TRUE = ['default'];

    public function __construct(
        public int $users,
        public int $per_user_stars,
        public bool $default = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: (int) ($data['users'] ?? 0),
            per_user_stars: (int) ($data['per_user_stars'] ?? 0),
            default: (bool) ($data['default'] ?? false),
        );
    }
}
