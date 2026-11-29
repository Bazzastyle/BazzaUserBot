<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel/supergroup creator
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantCreator.html
 *
 * @param int $user_id User ID
 * @param Type\ChatAdminRights $admin_rights Creator admin rights
 * @param string|null $rank The role (rank) of the group creator in the group: just an arbitrary
 *     string, `admin` by default
 */
final readonly class ChannelParticipantCreator implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipantCreator';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $admin_rights,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            admin_rights: Hydrator::object($data['admin_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class),
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
