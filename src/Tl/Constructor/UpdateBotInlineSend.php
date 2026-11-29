<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The result of an inline query that was chosen by a user and sent to their chat partner. Please
 *     see our documentation on the feedback collecting for details on how to enable these updates for
 *     your bot.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotInlineSend.html
 *
 * @param int $user_id The user that chose the result
 * @param string $query The query that was used to obtain the result
 * @param string $id The unique identifier for the result that was chosen
 * @param Type\GeoPoint|null $geo Optional. Sender location, only for bots that require user
 *     location
 * @param Type\InputBotInlineMessageID|null $msg_id Identifier of the sent inline message. Available
 *     only if there is an inline keyboard attached to
 *     the message. Will be also received in callback
 *     queries and can be used to edit the message.
 */
final readonly class UpdateBotInlineSend implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotInlineSend';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public string $query,
        public string $id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint $geo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID $msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            query: (string) ($data['query'] ?? ''),
            id: (string) ($data['id'] ?? ''),
            geo: isset($data['geo']) ? Hydrator::object($data['geo'], \Bazzastyle\BazzaUserBot\Tl\Type\GeoPoint::class) : null,
            msg_id: isset($data['msg_id']) ? Hydrator::object($data['msg_id'], \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID::class) : null,
        );
    }
}
