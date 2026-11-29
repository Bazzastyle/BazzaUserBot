<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Theme
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/theme.html
 *
 * @param int $id Theme ID
 * @param int $access_hash Theme access hash
 * @param string $slug Unique theme ID
 * @param string $title Theme name
 * @param bool $creator Whether the current user is the creator of this theme
 * @param bool $default Whether this is the default theme
 * @param bool $for_chat Whether this theme is meant to be used as a [chat
 *     theme](https://telegram.org/blog/chat-themes-interactive-emoji-read-receipts)
 * @param Type\Document|null $document Theme
 * @param list<Type\ThemeSettings>|null $settings Theme settings
 * @param string|null $emoticon Theme emoji
 * @param int|null $installs_count Installation count
 */
final readonly class Theme implements \Bazzastyle\BazzaUserBot\Tl\Type\Theme
{
    use ConstructorTrait;

    public const TL = 'theme';
    public const FLAG_TRUE = ['creator', 'default', 'for_chat'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $slug,
        public string $title,
        public bool $creator = false,
        public bool $default = false,
        public bool $for_chat = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
        public ?array $settings = null,
        public ?string $emoticon = null,
        public ?int $installs_count = null,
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
            default: (bool) ($data['default'] ?? false),
            for_chat: (bool) ($data['for_chat'] ?? false),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            settings: isset($data['settings']) ? Hydrator::list($data['settings'], \Bazzastyle\BazzaUserBot\Tl\Type\ThemeSettings::class) : null,
            emoticon: isset($data['emoticon']) ? (string) $data['emoticon'] : null,
            installs_count: isset($data['installs_count']) ? (int) $data['installs_count'] : null,
        );
    }
}
