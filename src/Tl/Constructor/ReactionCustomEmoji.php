<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Custom emoji message reaction
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reactionCustomEmoji.html
 *
 * @param int $document_id [Custom emoji document ID](https://core.telegram.org/api/custom-emoji)
 */
final readonly class ReactionCustomEmoji implements \Bazzastyle\BazzaUserBot\Tl\Type\Reaction
{
    use ConstructorTrait;

    public const TL = 'reactionCustomEmoji';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
        );
    }
}
