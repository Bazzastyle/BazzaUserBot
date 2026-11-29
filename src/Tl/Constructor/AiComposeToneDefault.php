<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * aiComposeToneDefault attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/aiComposeToneDefault.html
 *
 * @param string $tone
 * @param int $emoji_id
 * @param string $title
 */
final readonly class AiComposeToneDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone
{
    use ConstructorTrait;

    public const TL = 'aiComposeToneDefault';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $tone,
        public int $emoji_id,
        public string $title,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            tone: (string) ($data['tone'] ?? ''),
            emoji_id: (int) ($data['emoji_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
        );
    }
}
