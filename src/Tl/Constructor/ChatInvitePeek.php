<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A chat invitation that also allows peeking into the group to read messages without joining it.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInvitePeek.html
 *
 * @param Type\Chat $chat Chat information
 * @param int $expires Read-only anonymous access to this group will be revoked at this date
 */
final readonly class ChatInvitePeek implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite
{
    use ConstructorTrait;

    public const TL = 'chatInvitePeek';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Chat $chat,
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat: Hydrator::object($data['chat'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
