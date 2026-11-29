<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.chatInviteJoinResultWebView attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chatInviteJoinResultWebView.html
 *
 * @param int $bot_id
 * @param int $query_id
 * @param list<Type\User> $users
 */
final readonly class ChatInviteJoinResultWebView implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult
{
    use ConstructorTrait;

    public const TL = 'messages.chatInviteJoinResultWebView';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public int $query_id,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            query_id: (int) ($data['query_id'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
