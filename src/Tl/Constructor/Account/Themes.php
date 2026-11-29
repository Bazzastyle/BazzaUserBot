<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Installed themes
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.themes.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\Theme> $themes Themes
 */
final readonly class Themes implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\Themes
{
    use ConstructorTrait;

    public const TL = 'account.themes';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $themes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            themes: Hydrator::list($data['themes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Theme::class),
        );
    }
}
