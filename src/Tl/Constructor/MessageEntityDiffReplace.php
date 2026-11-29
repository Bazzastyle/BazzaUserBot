<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageEntityDiffReplace attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageEntityDiffReplace.html
 *
 * @param int $offset
 * @param int $length
 * @param string $old_text
 */
final readonly class MessageEntityDiffReplace implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity
{
    use ConstructorTrait;

    public const TL = 'messageEntityDiffReplace';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offset,
        public int $length,
        public string $old_text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offset: (int) ($data['offset'] ?? 0),
            length: (int) ($data['length'] ?? 0),
            old_text: (string) ($data['old_text'] ?? ''),
        );
    }
}
