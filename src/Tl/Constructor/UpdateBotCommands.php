<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The command set of a certain bot in a certain chat has changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotCommands.html
 *
 * @param Type\Peer $peer The affected chat
 * @param int $bot_id ID of the bot that changed its command set
 * @param list<Type\BotCommand> $commands New bot commands
 */
final readonly class UpdateBotCommands implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotCommands';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $bot_id,
        public array $commands,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            bot_id: (int) ($data['bot_id'] ?? 0),
            commands: Hydrator::list($data['commands'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BotCommand::class),
        );
    }
}
