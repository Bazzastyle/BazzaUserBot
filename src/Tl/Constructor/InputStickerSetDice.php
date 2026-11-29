<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used for fetching animated dice stickers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetDice.html
 *
 * @param string $emoticon The emoji, for now 🏀, 🎲 and 🎯 are supported
 */
final readonly class InputStickerSetDice implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetDice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $emoticon,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoticon: (string) ($data['emoticon'] ?? ''),
        );
    }
}
