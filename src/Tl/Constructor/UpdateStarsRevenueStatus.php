<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The Telegram Star balance of a channel/bot we own has changed ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStarsRevenueStatus.html
 *
 * @param Type\Peer $peer Channel/bot
 * @param Type\StarsRevenueStatus $status New Telegram Star balance.
 */
final readonly class UpdateStarsRevenueStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStarsRevenueStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsRevenueStatus $status,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            status: Hydrator::object($data['status'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsRevenueStatus::class),
        );
    }
}
