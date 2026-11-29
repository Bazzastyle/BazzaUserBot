<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * tonConnectNextEventId attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/tonConnectNextEventId.html
 *
 * @param int $event_id
 */
final readonly class TonConnectNextEventId implements \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectNextEventId
{
    use ConstructorTrait;

    public const TL = 'tonConnectNextEventId';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $event_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            event_id: (int) ($data['event_id'] ?? 0),
        );
    }
}
