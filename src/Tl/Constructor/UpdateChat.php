<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat (chat and/or chatFull) information was updated.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChat.html
 *
 * @param int $chat_id Chat ID
 */
final readonly class UpdateChat implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
        );
    }
}
