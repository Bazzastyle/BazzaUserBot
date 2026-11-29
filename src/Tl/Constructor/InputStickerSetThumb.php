<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Location of stickerset thumbnail (see files)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetThumb.html
 *
 * @param Type\InputStickerSet $stickerset Sticker set
 * @param int $thumb_version Thumbnail version
 */
final readonly class InputStickerSetThumb implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetThumb';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $stickerset,
        public int $thumb_version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stickerset: Hydrator::object($data['stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
            thumb_version: (int) ($data['thumb_version'] ?? 0),
        );
    }
}
