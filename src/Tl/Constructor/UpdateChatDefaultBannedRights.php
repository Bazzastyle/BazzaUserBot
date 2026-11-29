<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Default banned rights in a normal chat were updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatDefaultBannedRights.html
 *
 * @param Type\Peer $peer The chat
 * @param Type\ChatBannedRights $default_banned_rights New default banned rights
 * @param int $version Version
 */
final readonly class UpdateChatDefaultBannedRights implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatDefaultBannedRights';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $default_banned_rights,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            default_banned_rights: Hydrator::object($data['default_banned_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
