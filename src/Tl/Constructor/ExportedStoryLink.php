<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a story deep link.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/exportedStoryLink.html
 *
 * @param string $link The [story deep link](https://core.telegram.org/api/stories#story-links).
 */
final readonly class ExportedStoryLink implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedStoryLink
{
    use ConstructorTrait;

    public const TL = 'exportedStoryLink';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $link,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            link: (string) ($data['link'] ?? ''),
        );
    }
}
