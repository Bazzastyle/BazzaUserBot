<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * community attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/community.html
 *
 * @param int $id
 * @param string $title
 * @param Type\ChatPhoto $photo
 * @param int $date
 * @param bool $creator
 * @param bool $left
 * @param bool $min
 * @param bool $collapsed_in_dialogs
 * @param int|null $access_hash
 * @param Type\ChatAdminRights|null $admin_rights
 * @param Type\ChatBannedRights|null $default_banned_rights
 */
final readonly class Community implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'community';
    public const FLAG_TRUE = ['creator', 'left', 'min', 'collapsed_in_dialogs'];

    public function __construct(
        public int $id,
        public string $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto $photo,
        public int $date,
        public bool $creator = false,
        public bool $left = false,
        public bool $min = false,
        public bool $collapsed_in_dialogs = false,
        public ?int $access_hash = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $default_banned_rights = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto::class),
            date: (int) ($data['date'] ?? 0),
            creator: (bool) ($data['creator'] ?? false),
            left: (bool) ($data['left'] ?? false),
            min: (bool) ($data['min'] ?? false),
            collapsed_in_dialogs: (bool) ($data['collapsed_in_dialogs'] ?? false),
            access_hash: isset($data['access_hash']) ? (int) $data['access_hash'] : null,
            admin_rights: isset($data['admin_rights']) ? Hydrator::object($data['admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            default_banned_rights: isset($data['default_banned_rights']) ? Hydrator::object($data['default_banned_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class) : null,
        );
    }
}
