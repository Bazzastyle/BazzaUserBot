<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Someone has requested to join a chat or channel (bots only, users will receive an
 *     updatePendingJoinRequests, instead)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotChatInviteRequester.html
 *
 * @param Type\Peer $peer The chat or channel in question
 * @param int $date When was the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) made
 * @param int $user_id The user ID that is asking to join the chat or channel
 * @param string $about Bio of the user
 * @param Type\ExportedChatInvite $invite Chat invite link that was used by the user to send the
 *     [join request
 *     »](https://core.telegram.org/api/invites#join-requests)
 * @param int $qts [QTS](https://core.telegram.org/api/updates) event sequence identifier
 * @param int|null $query_id
 */
final readonly class UpdateBotChatInviteRequester implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotChatInviteRequester';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $date,
        public int $user_id,
        public string $about,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite,
        public int $qts,
        public ?int $query_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            about: (string) ($data['about'] ?? ''),
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            qts: (int) ($data['qts'] ?? 0),
            query_id: isset($data['query_id']) ? (int) $data['query_id'] : null,
        );
    }
}
