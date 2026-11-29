<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a custom emoji.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEntityCustomEmoji.html
 *
 * @param int $offset Offset of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $length Length of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $document_id Document ID of the [custom
 *     emoji](https://core.telegram.org/api/custom-emoji), use
 *     [messages.getCustomEmojiDocuments](https://docs.madelineproto.xyz/API_docs/methods/messages.getCustomEmojiDocuments.html)
 *     to fetch the emoji animation and the actual emoji it represents.
 */
final readonly class MessageEntityCustomEmoji implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity
{
    use ConstructorTrait;

    public const TL = 'messageEntityCustomEmoji';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $length,
        public int $document_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            length: (int) ($data['length'] ?? 0),
            document_id: (int) ($data['document_id'] ?? 0),
        );
    }
}
