<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message entity mentioning a user by @username; messageEntityMentionName can also be used to
 *     mention users by their ID.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEntityMention.html
 *
 * @param int $offset Offset of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $length Length of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 */
final readonly class MessageEntityMention implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity
{
    use ConstructorTrait;

    public const TL = 'messageEntityMention';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $length,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            length: (int) ($data['length'] ?? 0),
        );
    }
}
