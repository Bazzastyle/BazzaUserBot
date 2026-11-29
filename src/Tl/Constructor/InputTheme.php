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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputTheme.html
 *
 * @param int $id ID
 * @param int $access_hash Access hash
 */
final readonly class InputTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\InputTheme
{
    use ConstructorTrait;

    public const TL = 'inputTheme';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
