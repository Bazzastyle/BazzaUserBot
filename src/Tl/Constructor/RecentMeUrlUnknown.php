<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Unknown t.me url
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentMeUrlUnknown.html
 *
 * @param string $url URL
 */
final readonly class RecentMeUrlUnknown implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl
{
    use ConstructorTrait;

    public const TL = 'recentMeUrlUnknown';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
