<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a sticker
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeSticker.html
 *
 * @param string $alt Alternative emoji representation of sticker
 * @param Type\InputStickerSet $stickerset Associated stickerset
 * @param bool $mask Whether this is a mask sticker
 * @param Type\MaskCoords|null $mask_coords Mask coordinates (if this is a mask sticker, attached to
 *     a photo)
 */
final readonly class DocumentAttributeSticker implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeSticker';
    public const FLAG_TRUE = ['mask'];

    public function __construct(
        public string $alt,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $stickerset,
        public bool $mask = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords $mask_coords = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            alt: (string) ($data['alt'] ?? ''),
            stickerset: Hydrator::object($data['stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
            mask: (bool) ($data['mask'] ?? false),
            mask_coords: isset($data['mask_coords']) ? Hydrator::object($data['mask_coords'], \Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords::class) : null,
        );
    }
}
