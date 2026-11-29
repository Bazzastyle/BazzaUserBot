<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a bot mini app that can be launched from the attachment menu »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBotsBot.html
 *
 * @param Type\AttachMenuBot $bot Represents a [bot mini app that can be launched from the
 *     attachment menu »](https://core.telegram.org/api/bots/attach)
 * @param list<Type\User> $users Info about related users and bots
 */
final readonly class AttachMenuBotsBot implements \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotsBot
{
    use ConstructorTrait;

    public const TL = 'attachMenuBotsBot';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBot $bot,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot: Hydrator::object($data['bot'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBot::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
