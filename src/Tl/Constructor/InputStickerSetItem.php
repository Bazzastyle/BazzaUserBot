<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sticker in a stickerset
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetItem.html
 *
 * @param Type\InputDocument $document The sticker
 * @param string $emoji Associated emoji
 * @param Type\MaskCoords|null $mask_coords Coordinates for mask sticker
 * @param string|null $keywords Set of keywords, separated by commas (can't be provided for mask
 *     stickers)
 */
final readonly class InputStickerSetItem implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSetItem
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetItem';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $document,
        public string $emoji,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords $mask_coords = null,
        public ?string $keywords = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
            emoji: (string) ($data['emoji'] ?? ''),
            mask_coords: isset($data['mask_coords']) ? Hydrator::object($data['mask_coords'], \Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords::class) : null,
            keywords: isset($data['keywords']) ? (string) $data['keywords'] : null,
        );
    }
}
