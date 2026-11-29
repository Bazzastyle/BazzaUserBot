<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message entity representing a user mention: for creating a mention use
 *     inputMessageEntityMentionName.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEntityMentionName.html
 *
 * @param int $offset Offset of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $length Length of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $user_id Identifier of the user that was mentioned
 */
final readonly class MessageEntityMentionName implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity
{
    use ConstructorTrait;

    public const TL = 'messageEntityMentionName';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $length,
        public int $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            length: (int) ($data['length'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
        );
    }
}
