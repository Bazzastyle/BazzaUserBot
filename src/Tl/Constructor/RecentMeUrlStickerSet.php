<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recent t.me stickerset installation URL
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentMeUrlStickerSet.html
 *
 * @param string $url t.me URL
 * @param Type\StickerSetCovered $set Stickerset
 */
final readonly class RecentMeUrlStickerSet implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl
{
    use ConstructorTrait;

    public const TL = 'recentMeUrlStickerSet';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered $set,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            set: Hydrator::object($data['set'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered::class),
        );
    }
}
