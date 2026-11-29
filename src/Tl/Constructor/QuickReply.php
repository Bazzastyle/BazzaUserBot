<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A quick reply shortcut.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/quickReply.html
 *
 * @param int $shortcut_id Unique shortcut ID.
 * @param string $shortcut Shortcut name.
 * @param int $top_message ID of the last message in the shortcut.
 * @param int $count Total number of messages in the shortcut.
 */
final readonly class QuickReply implements \Bazzastyle\BazzaUserBot\Tl\Type\QuickReply
{
    use ConstructorTrait;

    public const TL = 'quickReply';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $shortcut_id,
        public string $shortcut,
        public int $top_message,
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut_id: (int) ($data['shortcut_id'] ?? 0),
            shortcut: (string) ($data['shortcut'] ?? ''),
            top_message: (int) ($data['top_message'] ?? 0),
            count: (int) ($data['count'] ?? 0),
        );
    }
}
