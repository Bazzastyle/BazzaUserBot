<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The participant list of a certain group call has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallParticipants.html
 *
 * @param Type\InputGroupCall $call Group call
 * @param list<Type\GroupCallParticipant> $participants New participant list
 * @param int $version Version
 */
final readonly class UpdateGroupCallParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCallParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public array $participants,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            participants: Hydrator::list($data['participants'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallParticipant::class),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
