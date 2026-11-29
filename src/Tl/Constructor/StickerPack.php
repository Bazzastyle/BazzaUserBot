<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A stickerpack is a group of stickers associated to the same emoji.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerPack.html
 *
 * @param string $emoticon Emoji
 * @param list<int> $documents Stickers
 */
final readonly class StickerPack implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerPack
{
    use ConstructorTrait;

    public const TL = 'stickerPack';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $emoticon,
        public array $documents,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoticon: (string) ($data['emoticon'] ?? ''),
            documents: (array) Hydrator::deep($data['documents'] ?? []),
        );
    }
}
