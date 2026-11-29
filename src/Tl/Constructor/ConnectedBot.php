<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a connected business bot ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/connectedBot.html
 *
 * @param int $bot_id ID of the connected bot
 * @param Type\BusinessBotRecipients $recipients Specifies the private chats that a [connected
 *     business bot
 *     »](https://core.telegram.org/api/bots/connected-business-bots)
 *     may receive messages and interact with.
 * @param Type\BusinessBotRights $rights Business bot rights.
 * @param string|null $device
 * @param int|null $date
 * @param string|null $location
 */
final readonly class ConnectedBot implements \Bazzastyle\BazzaUserBot\Tl\Type\ConnectedBot
{
    use ConstructorTrait;

    public const TL = 'connectedBot';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRecipients $recipients,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights $rights,
        public ?string $device = null,
        public ?int $date = null,
        public ?string $location = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            recipients: Hydrator::object($data['recipients'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRecipients::class),
            rights: Hydrator::object($data['rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights::class),
            device: isset($data['device']) ? (string) $data['device'] : null,
            date: isset($data['date']) ? (int) $data['date'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
        );
    }
}
