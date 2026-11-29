<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about currently connected business bots.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.connectedBots.html
 *
 * @param list<Type\ConnectedBot> $connected_bots Info about the connected bots
 * @param list<Type\User> $users Bot information
 */
final readonly class ConnectedBots implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ConnectedBots
{
    use ConstructorTrait;

    public const TL = 'account.connectedBots';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $connected_bots,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            connected_bots: Hydrator::list($data['connected_bots'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ConnectedBot::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
