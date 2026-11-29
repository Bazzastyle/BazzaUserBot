<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a sent inline message from the perspective of a bot
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageID64.html
 *
 * @param int $dc_id DC ID to use when working with this inline message
 * @param int $owner_id ID of the owner of this message
 * @param int $id ID of message
 * @param int $access_hash Access hash of message
 */
final readonly class InputBotInlineMessageID64 implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageID64';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc_id,
        public int $owner_id,
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_id: (int) ($data['dc_id'] ?? 0),
            owner_id: (int) ($data['owner_id'] ?? 0),
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
