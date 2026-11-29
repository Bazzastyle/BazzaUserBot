<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Admin permissions of a user in a basic group were changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipantAdmin.html
 *
 * @param int $chat_id Chat ID
 * @param int $user_id ID of the (de)admined user
 * @param bool $is_admin Whether the user was rendered admin
 * @param int $version Used in basic groups to reorder updates and make sure that all of them was
 *     received.
 */
final readonly class UpdateChatParticipantAdmin implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipantAdmin';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $user_id,
        public bool $is_admin,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            is_admin: (bool) ($data['is_admin'] ?? false),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
