<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Composition of chat participants changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChatParticipants.html
 *
 * @param Type\ChatParticipants $participants Updated chat participants
 */
final readonly class UpdateChatParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChatParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants $participants,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            participants: Hydrator::object($data['participants'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants::class),
        );
    }
}
