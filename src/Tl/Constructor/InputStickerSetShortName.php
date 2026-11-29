<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stickerset by short name, from a stickerset deep link »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetShortName.html
 *
 * @param string $short_name Short name from a [stickerset deep link
 *     »](https://core.telegram.org/api/links#stickerset-links)
 */
final readonly class InputStickerSetShortName implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetShortName';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $short_name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            short_name: (string) ($data['short_name'] ?? ''),
        );
    }
}
