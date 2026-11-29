<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a range of chat messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageRange.html
 *
 * @param int $min_id Start of range (message ID)
 * @param int $max_id End of range (message ID)
 */
final readonly class MessageRange implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageRange
{
    use ConstructorTrait;

    public const TL = 'messageRange';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $min_id,
        public int $max_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            min_id: (int) ($data['min_id'] ?? 0),
            max_id: (int) ($data['max_id'] ?? 0),
        );
    }
}
