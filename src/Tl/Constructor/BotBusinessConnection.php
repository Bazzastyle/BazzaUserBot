<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a bot business connection.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botBusinessConnection.html
 *
 * @param string $connection_id Business connection ID, used to identify messages coming from the
 *     connection and to reply to them as specified [here
 *     »](https://core.telegram.org/api/bots/connected-business-bots).
 * @param int $user_id ID of the user that the bot is connected to via this connection.
 * @param int $dc_id ID of the datacenter where to send queries wrapped in a
 *     [invokeWithBusinessConnection](https://docs.madelineproto.xyz/API_docs/methods/invokeWithBusinessConnection.html)
 *     as specified [here
 *     »](https://core.telegram.org/api/bots/connected-business-bots).
 * @param int $date When was the connection created.
 * @param bool $disabled Whether this business connection is currently disabled
 * @param Type\BusinessBotRights|null $rights Business bot rights.
 */
final readonly class BotBusinessConnection implements \Bazzastyle\BazzaUserBot\Tl\Type\BotBusinessConnection
{
    use ConstructorTrait;

    public const TL = 'botBusinessConnection';
    public const FLAG_TRUE = ['disabled'];

    public function __construct(
        public string $connection_id,
        public int $user_id,
        public int $dc_id,
        public int $date,
        public bool $disabled = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights $rights = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            connection_id: (string) ($data['connection_id'] ?? ''),
            user_id: (int) ($data['user_id'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            disabled: (bool) ($data['disabled'] ?? false),
            rights: isset($data['rights']) ? Hydrator::object($data['rights'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights::class) : null,
        );
    }
}
