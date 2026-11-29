<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * aiComposeTone attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/aiComposeTone.html
 *
 * @param int $id
 * @param int $access_hash
 * @param string $slug
 * @param string $title
 * @param bool $creator
 * @param int|null $emoji_id
 * @param string|null $prompt
 * @param int|null $installs_count
 * @param int|null $author_id
 * @param Type\AiComposeToneExample|null $example_english
 */
final readonly class AiComposeTone implements \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone
{
    use ConstructorTrait;

    public const TL = 'aiComposeTone';
    public const FLAG_TRUE = ['creator'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $slug,
        public string $title,
        public bool $creator = false,
        public ?int $emoji_id = null,
        public ?string $prompt = null,
        public ?int $installs_count = null,
        public ?int $author_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\AiComposeToneExample $example_english = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            slug: (string) ($data['slug'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            creator: (bool) ($data['creator'] ?? false),
            emoji_id: isset($data['emoji_id']) ? (int) $data['emoji_id'] : null,
            prompt: isset($data['prompt']) ? (string) $data['prompt'] : null,
            installs_count: isset($data['installs_count']) ? (int) $data['installs_count'] : null,
            author_id: isset($data['author_id']) ? (int) $data['author_id'] : null,
            example_english: isset($data['example_english']) ? Hydrator::object($data['example_english'], \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeToneExample::class) : null,
        );
    }
}
