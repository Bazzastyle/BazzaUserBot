<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Fetch only kicked participants
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantsKicked.html
 *
 * @param string $q Optional filter for searching kicked participants by name (otherwise empty)
 */
final readonly class ChannelParticipantsKicked implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipantsFilter
{
    use ConstructorTrait;

    public const TL = 'channelParticipantsKicked';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $q,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            q: (string) ($data['q'] ?? ''),
        );
    }
}
