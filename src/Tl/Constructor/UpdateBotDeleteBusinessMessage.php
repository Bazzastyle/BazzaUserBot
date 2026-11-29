<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was deleted in a connected business chat ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotDeleteBusinessMessage.html
 *
 * @param string $connection_id Business connection ID.
 * @param Type\Peer $peer [Peer](https://core.telegram.org/api/peers) where the messages were
 *     deleted.
 * @param list<int> $messages IDs of the messages that were deleted.
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateBotDeleteBusinessMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotDeleteBusinessMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $connection_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $messages,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            connection_id: (string) ($data['connection_id'] ?? ''),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
