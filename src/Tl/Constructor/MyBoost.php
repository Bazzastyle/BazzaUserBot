<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains information about a single boost slot ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/myBoost.html
 *
 * @param int $slot [Boost slot ID »](https://core.telegram.org/api/boost)
 * @param int $date When (unixtime) we started boosting the `peer`, `0` otherwise.
 * @param int $expires Indicates the (unixtime) expiration date of the boost in `peer` (`0` if
 *     `peer` is not set).
 * @param Type\Peer|null $peer If set, indicates this slot is currently occupied, i.e. we are
 *     [boosting](https://core.telegram.org/api/boost) this peer. Note that
 *     we can assign multiple boost slots to the same peer.
 * @param int|null $cooldown_until_date If `peer` is set, indicates the (unixtime) date after which
 *     this boost can be reassigned to another channel.
 */
final readonly class MyBoost implements \Bazzastyle\BazzaUserBot\Tl\Type\MyBoost
{
    use ConstructorTrait;

    public const TL = 'myBoost';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $slot,
        public int $date,
        public int $expires,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?int $cooldown_until_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slot: (int) ($data['slot'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            expires: (int) ($data['expires'] ?? 0),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            cooldown_until_date: isset($data['cooldown_until_date']) ? (int) $data['cooldown_until_date'] : null,
        );
    }
}
