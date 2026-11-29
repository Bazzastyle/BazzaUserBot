<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a sent inline message from the perspective of a bot (legacy constructor)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageID.html
 *
 * @param int $dc_id DC ID to use when working with this inline message
 * @param int $id ID of message, contains both the (32-bit, legacy) owner ID and the message ID,
 *     used only for Bot API backwards compatibility with 32-bit user ID.
 * @param int $access_hash Access hash of message
 */
final readonly class InputBotInlineMessageID implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageID';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc_id,
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_id: (int) ($data['dc_id'] ?? 0),
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
