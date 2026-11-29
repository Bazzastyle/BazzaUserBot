<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Connecting or disconnecting a business bot or changing the connection settings will emit an
 *     updateBotBusinessConnect update to the bot, with the new settings and a connection_id that will
 *     be used by the bot to handle updates from and send messages as the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotBusinessConnect.html
 *
 * @param Type\BotBusinessConnection $connection Business connection settings
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateBotBusinessConnect implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotBusinessConnect';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotBusinessConnection $connection,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            connection: Hydrator::object($data['connection'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotBusinessConnection::class),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
