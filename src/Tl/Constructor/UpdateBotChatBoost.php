<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A channel/supergroup boost has changed (bots only)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotChatBoost.html
 *
 * @param Type\Peer $peer Channel
 * @param Type\Boost $boost New boost information
 * @param int $qts [QTS](https://core.telegram.org/api/updates) event sequence identifier
 */
final readonly class UpdateBotChatBoost implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotChatBoost';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Boost $boost,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            boost: Hydrator::object($data['boost'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Boost::class),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
