<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message ID, for which PUSH-notifications were cancelled.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/receivedNotifyMessage.html
 *
 * @param int $id Message ID, for which PUSH-notifications were canceled
 * @param int $flags
 */
final readonly class ReceivedNotifyMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\ReceivedNotifyMessage
{
    use ConstructorTrait;

    public const TL = 'receivedNotifyMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $flags,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            flags: (int) ($data['flags'] ?? 0),
        );
    }
}
