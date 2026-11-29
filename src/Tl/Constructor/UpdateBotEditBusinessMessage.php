<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was edited in a connected business chat ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotEditBusinessMessage.html
 *
 * @param string $connection_id Business connection ID
 * @param Type\Message $message New message.
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 * @param Type\Message|null $reply_to_message The message that `message` is replying to.
 */
final readonly class UpdateBotEditBusinessMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotEditBusinessMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $connection_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public int $qts,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Message $reply_to_message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            connection_id: (string) ($data['connection_id'] ?? ''),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            qts: (int) ($data['qts'] ?? 0),
            reply_to_message: isset($data['reply_to_message']) ? Hydrator::object($data['reply_to_message'], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class) : null,
        );
    }
}
