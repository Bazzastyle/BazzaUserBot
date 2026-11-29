<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Theme by theme ID
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputThemeSlug.html
 *
 * @param string $slug Unique theme ID obtained from a [theme deep link
 *     »](https://core.telegram.org/api/links#theme-links)
 */
final readonly class InputThemeSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme
{
    use ConstructorTrait;

    public const TL = 'inputThemeSlug';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
