<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Telegram Business introduction ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBusinessIntro.html
 *
 * @param string $title Title of the introduction message
 * @param string $description Profile introduction
 * @param Type\InputDocument|null $sticker Optional introduction
 *     [sticker](https://core.telegram.org/api/stickers).
 */
final readonly class InputBusinessIntro implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessIntro
{
    use ConstructorTrait;

    public const TL = 'inputBusinessIntro';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $description,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $sticker = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            sticker: isset($data['sticker']) ? Hydrator::object($data['sticker'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
        );
    }
}
