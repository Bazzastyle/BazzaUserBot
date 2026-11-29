<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user is preparing a message in a group; typing, recording, uploading, etc. This update is
 *     valid for 6 seconds. If no further updates of this kind are received after 6 seconds, it should
 *     be considered that the user stopped doing whatever they were doing
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatUserTyping.html
 *
 * @param int $chat_id Group id
 * @param Type\Peer $from_id Peer that started typing (can be the chat itself, in case of anonymous
 *     admins).
 * @param Type\SendMessageAction $action Type of action
 */
final readonly class UpdateChatUserTyping implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatUserTyping';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction $action,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction::class),
        );
    }
}
