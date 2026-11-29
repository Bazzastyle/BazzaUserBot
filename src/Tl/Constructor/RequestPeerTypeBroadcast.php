<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Choose a channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestPeerTypeBroadcast.html
 *
 * @param bool $creator Whether to allow only choosing channels that were created by the current
 *     user.
 * @param bool|null $has_username If specified, allows only choosing channels with or without a
 *     username, according to the value of
 *     [Bool](https://docs.madelineproto.xyz/API_docs/types/Bool.html).
 * @param Type\ChatAdminRights|null $user_admin_rights If specified, allows only choosing channels
 *     where the current user is an admin with at
 *     least the specified admin rights.
 * @param Type\ChatAdminRights|null $bot_admin_rights If specified, allows only choosing channels
 *     where the bot is an admin with at least the
 *     specified admin rights.
 */
final readonly class RequestPeerTypeBroadcast implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType
{
    use ConstructorTrait;

    public const TL = 'requestPeerTypeBroadcast';
    public const FLAG_TRUE = ['creator'];

    public function __construct(
        public bool $creator = false,
        public ?bool $has_username = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $user_admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $bot_admin_rights = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            creator: (bool) ($data['creator'] ?? false),
            has_username: isset($data['has_username']) ? (bool) $data['has_username'] : null,
            user_admin_rights: isset($data['user_admin_rights']) ? Hydrator::object($data['user_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            bot_admin_rights: isset($data['bot_admin_rights']) ? Hydrator::object($data['bot_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
        );
    }
}
