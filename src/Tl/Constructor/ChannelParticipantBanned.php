<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Banned/kicked user
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantBanned.html
 *
 * @param Type\Peer $peer The banned peer
 * @param int $kicked_by User was kicked by the specified admin
 * @param int $date When did the user join the group
 * @param Type\ChatBannedRights $banned_rights Banned [rights](https://core.telegram.org/api/rights)
 * @param bool $left Whether the user has left the group
 * @param string|null $rank
 */
final readonly class ChannelParticipantBanned implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipantBanned';
    public const FLAG_TRUE = ['left'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $kicked_by,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $banned_rights,
        public bool $left = false,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            kicked_by: (int) ($data['kicked_by'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            banned_rights: Hydrator::object($data['banned_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class),
            left: (bool) ($data['left'] ?? false),
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
