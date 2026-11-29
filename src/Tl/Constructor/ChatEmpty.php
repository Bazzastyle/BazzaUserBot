<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor, group doesn't exist
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatEmpty.html
 *
 * @param int $id Group identifier
 */
final readonly class ChatEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'chatEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
