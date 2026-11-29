<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group members.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatParticipants.html
 *
 * @param int $chat_id Group identifier
 * @param list<Type\ChatParticipant> $participants List of group members
 * @param int $version Group version number
 */
final readonly class ChatParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants
{
    use ConstructorTrait;

    public const TL = 'chatParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public array $participants,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            participants: Hydrator::list($data['participants'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipant::class),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
