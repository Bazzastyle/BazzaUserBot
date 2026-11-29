<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateChatParticipantRank attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipantRank.html
 *
 * @param int $chat_id
 * @param int $user_id
 * @param string $rank
 * @param int $version
 */
final readonly class UpdateChatParticipantRank implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipantRank';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public int $user_id,
        public string $rank,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            rank: (string) ($data['rank'] ?? ''),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
