<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Choose a chat or supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestPeerTypeChat.html
 *
 * @param bool $creator Whether to allow only choosing chats or supergroups that were created by the
 *     current user.
 * @param bool $bot_participant Whether to allow only choosing chats or supergroups where the bot is
 *     a participant.
 * @param bool|null $has_username If specified, allows only choosing channels with or without a
 *     username, according to the value of
 *     [Bool](https://docs.madelineproto.xyz/API_docs/types/Bool.html).
 * @param bool|null $forum If specified, allows only choosing chats or supergroups that are or
 *     aren't [forums](https://core.telegram.org/api/forum), according to the
 *     value of [Bool](https://docs.madelineproto.xyz/API_docs/types/Bool.html).
 * @param Type\ChatAdminRights|null $user_admin_rights If specified, allows only choosing chats or
 *     supergroups where the current user is an
 *     admin with at least the specified admin
 *     rights.
 * @param Type\ChatAdminRights|null $bot_admin_rights If specified, allows only choosing chats or
 *     supergroups where the bot is an admin with at
 *     least the specified admin rights.
 */
final readonly class RequestPeerTypeChat implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType
{
    use ConstructorTrait;

    public const TL = 'requestPeerTypeChat';
    public const FLAG_TRUE = ['creator', 'bot_participant'];

    public function __construct(
        public bool $creator = false,
        public bool $bot_participant = false,
        public ?bool $has_username = null,
        public ?bool $forum = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $user_admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $bot_admin_rights = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            creator: (bool) ($data['creator'] ?? false),
            bot_participant: (bool) ($data['bot_participant'] ?? false),
            has_username: isset($data['has_username']) ? (bool) $data['has_username'] : null,
            forum: isset($data['forum']) ? (bool) $data['forum'] : null,
            user_admin_rights: isset($data['user_admin_rights']) ? Hydrator::object($data['user_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            bot_admin_rights: isset($data['bot_admin_rights']) ? Hydrator::object($data['bot_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
        );
    }
}
