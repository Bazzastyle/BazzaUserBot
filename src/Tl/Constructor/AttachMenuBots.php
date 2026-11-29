<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a list of bot mini apps that can be launched from the attachment menu »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBots.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\AttachMenuBot> $bots List of [bot mini apps that can be launched from the
 *     attachment menu
 *     »](https://core.telegram.org/api/bots/attach)
 * @param list<Type\User> $users Info about related users/bots
 */
final readonly class AttachMenuBots implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBots
{
    use ConstructorTrait;

    public const TL = 'attachMenuBots';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $bots,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            bots: Hydrator::list($data['bots'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBot::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
