<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Fetch only participants that are also contacts
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantsContacts.html
 *
 * @param string $q Optional search query for searching contact participants by name
 */
final readonly class ChannelParticipantsContacts implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipantsFilter
{
    use ConstructorTrait;

    public const TL = 'channelParticipantsContacts';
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
