<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * shareThemeBackdrops attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/shareThemeBackdrops.html
 *
 * @param int $hash
 * @param list<Type\ShareThemeBackdropOption> $backdrops
 */
final readonly class ShareThemeBackdrops implements \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdrops
{
    use ConstructorTrait;

    public const TL = 'shareThemeBackdrops';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $backdrops,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            backdrops: Hydrator::list($data['backdrops'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdropOption::class),
        );
    }
}
