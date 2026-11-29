<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A cloud theme was updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateTheme.html
 *
 * @param Type\Theme $theme Theme
 */
final readonly class UpdateTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateTheme';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Theme $theme,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            theme: Hydrator::object($data['theme'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Theme::class),
        );
    }
}
