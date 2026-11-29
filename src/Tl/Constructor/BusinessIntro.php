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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessIntro.html
 *
 * @param string $title Title of the introduction message (max [intro_title_length_limit
 *     »](https://core.telegram.org/api/config#intro-title-length-limit) UTF-8
 *     characters).
 * @param string $description Profile introduction (max [intro_description_length_limit
 *     »](https://core.telegram.org/api/config#intro-description-length-limit)
 *     UTF-8 characters).
 * @param Type\Document|null $sticker Optional introduction
 *     [sticker](https://core.telegram.org/api/stickers).
 */
final readonly class BusinessIntro implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessIntro
{
    use ConstructorTrait;

    public const TL = 'businessIntro';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $description,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $sticker = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            sticker: isset($data['sticker']) ? Hydrator::object($data['sticker'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
