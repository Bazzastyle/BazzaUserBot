<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel/supergroup participant
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipant.html
 *
 * @param int $user_id Participant user ID
 * @param int $date Date joined
 * @param int|null $subscription_until_date If set, contains the expiration date of the current
 *     [Telegram Star subscription period
 *     »](https://core.telegram.org/api/stars#star-subscriptions)
 *     for the specified participant.
 * @param string|null $rank
 */
final readonly class ChannelParticipant implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipant';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $date,
        public ?int $subscription_until_date = null,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            subscription_until_date: isset($data['subscription_until_date']) ? (int) $data['subscription_until_date'] : null,
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
