<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * When and which user joined the chat using a chat invite
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInviteImporter.html
 *
 * @param int $user_id The user
 * @param int $date When did the user join
 * @param bool $requested Whether this user currently has a pending [join request
 *     »](https://core.telegram.org/api/invites#join-requests)
 * @param bool $via_chatlist The participant joined by importing a [chat folder deep link
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 * @param string|null $about For users with pending requests, contains bio of the user that
 *     requested to join
 * @param int|null $approved_by The administrator that approved the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) of the user
 */
final readonly class ChatInviteImporter implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatInviteImporter
{
    use ConstructorTrait;

    public const TL = 'chatInviteImporter';
    public const FLAG_TRUE = ['requested', 'via_chatlist'];

    public function __construct(
        public int $user_id,
        public int $date,
        public bool $requested = false,
        public bool $via_chatlist = false,
        public ?string $about = null,
        public ?int $approved_by = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            requested: (bool) ($data['requested'] ?? false),
            via_chatlist: (bool) ($data['via_chatlist'] ?? false),
            about: isset($data['about']) ? (string) $data['about'] : null,
            approved_by: isset($data['approved_by']) ? (int) $data['approved_by'] : null,
        );
    }
}
