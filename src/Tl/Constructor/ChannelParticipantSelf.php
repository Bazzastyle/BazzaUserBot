<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Myself
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantSelf.html
 *
 * @param int $user_id User ID
 * @param int $inviter_id User that invited me to the channel/supergroup
 * @param int $date When did I join the channel/supergroup
 * @param bool $via_request Whether I joined upon specific approval of an admin
 * @param int|null $subscription_until_date If set, contains the expiration date of the current
 *     [Telegram Star subscription period
 *     »](https://core.telegram.org/api/stars#star-subscriptions)
 *     for the specified participant.
 * @param string|null $rank
 */
final readonly class ChannelParticipantSelf implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipantSelf';
    public const FLAG_TRUE = ['via_request'];

    public function __construct(
        public int $user_id,
        public int $inviter_id,
        public int $date,
        public bool $via_request = false,
        public ?int $subscription_until_date = null,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            inviter_id: (int) ($data['inviter_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            via_request: (bool) ($data['via_request'] ?? false),
            subscription_until_date: isset($data['subscription_until_date']) ? (int) $data['subscription_until_date'] : null,
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
