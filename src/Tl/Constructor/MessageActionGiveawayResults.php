<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A giveaway has ended.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiveawayResults.html
 *
 * @param int $winners_count Number of winners in the giveaway
 * @param int $unclaimed_count Number of undistributed prizes
 * @param bool $stars If set, this is a [Telegram Star
 *     giveaway](https://core.telegram.org/api/stars#star-giveaways)
 */
final readonly class MessageActionGiveawayResults implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGiveawayResults';
    public const FLAG_TRUE = ['stars'];

    public function __construct(
        public int $winners_count,
        public int $unclaimed_count,
        public bool $stars = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            winners_count: (int) ($data['winners_count'] ?? 0),
            unclaimed_count: (int) ($data['unclaimed_count'] ?? 0),
            stars: (bool) ($data['stars'] ?? false),
        );
    }
}
