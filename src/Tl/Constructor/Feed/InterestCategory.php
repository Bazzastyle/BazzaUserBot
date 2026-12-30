<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.interestCategory attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.interestCategory.html
 *
 * @param int $id
 * @param string $title
 * @param string|null $emoji
 * @param int|null $emoji_document_id
 */
final readonly class InterestCategory implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\InterestCategory
{
    use ConstructorTrait;

    public const TL = 'feed.interestCategory';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public string $title,
        public ?string $emoji = null,
        public ?int $emoji_document_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            emoji: isset($data['emoji']) ? (string) $data['emoji'] : null,
            emoji_document_id: isset($data['emoji_document_id']) ? (int) $data['emoji_document_id'] : null,
        );
    }
}
