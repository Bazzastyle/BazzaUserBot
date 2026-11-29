<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A member has left the group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipantDelete.html
 *
 * @param int $chat_id Group ID
 * @param int $user_id ID of the user
 * @param int $version Used in basic groups to reorder updates and make sure that all of them was
 *     received.
 */
final readonly class UpdateChatParticipantDelete implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipantDelete';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $user_id,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
