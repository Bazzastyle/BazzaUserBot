<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a Telegram Premium giftcode link.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.checkedGiftCode.html
 *
 * @param int $date Creation date of the gift code.
 * @param int $days
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param bool $via_giveaway Whether this giftcode was created by a
 *     [giveaway](https://core.telegram.org/api/giveaways).
 * @param Type\Peer|null $from_id The peer that created the gift code.
 * @param int|null $giveaway_msg_id Message ID of the giveaway in the channel specified in
 *     `from_id`.
 * @param int|null $to_id The destination user of the gift.
 * @param int|null $used_date When was the giftcode imported, if it was imported.
 */
final readonly class CheckedGiftCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckedGiftCode
{
    use ConstructorTrait;

    public const TL = 'payments.checkedGiftCode';
    public const FLAG_TRUE = ['via_giveaway'];

    public function __construct(
        public int $date,
        public int $days,
        public array $chats,
        public array $users,
        public bool $via_giveaway = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?int $giveaway_msg_id = null,
        public ?int $to_id = null,
        public ?int $used_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            days: (int) ($data['days'] ?? 0),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            via_giveaway: (bool) ($data['via_giveaway'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            giveaway_msg_id: isset($data['giveaway_msg_id']) ? (int) $data['giveaway_msg_id'] : null,
            to_id: isset($data['to_id']) ? (int) $data['to_id'] : null,
            used_date: isset($data['used_date']) ? (int) $data['used_date'] : null,
        );
    }
}
