<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Join a conference call through an invitation link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGroupCallSlug.html
 *
 * @param string $slug Slug from the [conference link
 *     »](https://core.telegram.org/api/links#conference-links).
 */
final readonly class InputGroupCallSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall
{
    use ConstructorTrait;

    public const TL = 'inputGroupCallSlug';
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
