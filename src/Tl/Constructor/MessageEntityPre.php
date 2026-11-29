<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message entity representing a preformatted codeblock, allowing the user to specify a programming
 *     language for the codeblock.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEntityPre.html
 *
 * @param int $offset Offset of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param int $length Length of message entity within message (in [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length))
 * @param string $language Programming language of the code
 */
final readonly class MessageEntityPre implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity
{
    use ConstructorTrait;

    public const TL = 'messageEntityPre';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $length,
        public string $language,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            length: (int) ($data['length'] ?? 0),
            language: (string) ($data['language'] ?? ''),
        );
    }
}
