<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send a dice-based animated sticker
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaDice.html
 *
 * @param string $emoticon The emoji, for now 🏀, 🎲 and 🎯 are supported
 */
final readonly class InputMediaDice implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaDice';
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
