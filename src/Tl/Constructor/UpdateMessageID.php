<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sent message with random_id client identifier was assigned an identifier.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMessageID.html
 *
 * @param int $id **id** identifier of a respective
 *     [Message](https://docs.madelineproto.xyz/API_docs/types/Message.html)
 * @param int $random_id
 */
final readonly class UpdateMessageID implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMessageID';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $random_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            random_id: (int) ($data['random_id'] ?? 0),
        );
    }
}
