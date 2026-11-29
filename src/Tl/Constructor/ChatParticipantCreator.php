<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the creator of the group
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatParticipantCreator.html
 *
 * @param int $user_id ID of the user that created the group
 * @param string|null $rank
 */
final readonly class ChatParticipantCreator implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant
{
    use ConstructorTrait;

    public const TL = 'chatParticipantCreator';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
