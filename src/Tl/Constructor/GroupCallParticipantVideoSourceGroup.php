<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a group of video synchronization source identifiers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallParticipantVideoSourceGroup.html
 *
 * @param string $semantics SDP semantics
 * @param list<int> $sources Source IDs
 */
final readonly class GroupCallParticipantVideoSourceGroup implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipantVideoSourceGroup
{
    use ConstructorTrait;

    public const TL = 'groupCallParticipantVideoSourceGroup';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $semantics,
        public array $sources,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            semantics: (string) ($data['semantics'] ?? ''),
            sources: (array) Hydrator::deep($data['sources'] ?? []),
        );
    }
}
