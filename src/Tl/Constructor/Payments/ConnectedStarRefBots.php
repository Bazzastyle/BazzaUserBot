<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Active affiliations
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.connectedStarRefBots.html
 *
 * @param int $count Total number of active affiliations
 * @param list<Type\ConnectedBotStarRef> $connected_bots The affiliations
 * @param list<Type\User> $users Peers mentioned in `connected_bots`
 */
final readonly class ConnectedStarRefBots implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots
{
    use ConstructorTrait;

    public const TL = 'payments.connectedStarRefBots';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $connected_bots,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            connected_bots: Hydrator::list($data['connected_bots'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ConnectedBotStarRef::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
