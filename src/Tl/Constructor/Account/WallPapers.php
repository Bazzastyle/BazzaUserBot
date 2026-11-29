<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Installed wallpapers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.wallPapers.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\WallPaper> $wallpapers [Wallpapers](https://core.telegram.org/api/wallpapers)
 */
final readonly class WallPapers implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\WallPapers
{
    use ConstructorTrait;

    public const TL = 'account.wallPapers';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $wallpapers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            wallpapers: Hydrator::list($data['wallpapers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class),
        );
    }
}
