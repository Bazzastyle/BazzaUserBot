<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Number of online users in a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatOnlines.html
 *
 * @param int $onlines Number of online users
 */
final readonly class ChatOnlines implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatOnlines
{
    use ConstructorTrait;

    public const TL = 'chatOnlines';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $onlines,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            onlines: (int) ($data['onlines'] ?? 0),
        );
    }
}
