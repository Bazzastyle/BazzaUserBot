<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info on members is unavailable
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatParticipantsForbidden.html
 *
 * @param int $chat_id Group ID
 * @param Type\ChatParticipant|null $self_participant Info about the group membership of the current
 *     user
 */
final readonly class ChatParticipantsForbidden implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants
{
    use ConstructorTrait;

    public const TL = 'chatParticipantsForbidden';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant $self_participant = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            self_participant: isset($data['self_participant']) ? Hydrator::object($data['self_participant'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant::class) : null,
        );
    }
}
