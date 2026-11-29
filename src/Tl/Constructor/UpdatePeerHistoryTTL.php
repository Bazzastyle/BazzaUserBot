<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The Time-To-Live for messages sent by the current user in a specific chat has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePeerHistoryTTL.html
 *
 * @param Type\Peer $peer The chat
 * @param int|null $ttl_period The new Time-To-Live
 */
final readonly class UpdatePeerHistoryTTL implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePeerHistoryTTL';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public ?int $ttl_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
        );
    }
}
