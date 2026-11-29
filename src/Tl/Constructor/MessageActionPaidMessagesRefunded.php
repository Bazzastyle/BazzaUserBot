<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sent from peer A to B, indicates that A refunded all stars B previously paid to send messages to
 *     A, see here » for more info on paid messages.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaidMessagesRefunded.html
 *
 * @param int $count Number of paid messages affected by the refund.
 * @param int $stars Number of refunded stars.
 */
final readonly class MessageActionPaidMessagesRefunded implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPaidMessagesRefunded';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public int $stars,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            stars: (int) ($data['stars'] ?? 0),
        );
    }
}
