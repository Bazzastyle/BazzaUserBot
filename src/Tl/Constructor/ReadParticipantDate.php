<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about when a certain participant has read a message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/readParticipantDate.html
 *
 * @param int $user_id User ID
 * @param int $date When the user read the message
 */
final readonly class ReadParticipantDate implements \Bazzastyle\BazzaUserBot\Tl\Type\ReadParticipantDate
{
    use ConstructorTrait;

    public const TL = 'readParticipantDate';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
