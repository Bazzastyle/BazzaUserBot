<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Mini app » settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botAppSettings.html
 *
 * @param string|null $placeholder_path SVG placeholder logo, compressed using the same format used
 *     for [vector thumbnails
 *     »](https://core.telegram.org/api/files#vector-thumbnails).
 * @param int|null $background_color Default light mode background color
 * @param int|null $background_dark_color Default dark mode background color
 * @param int|null $header_color Default light mode header color
 * @param int|null $header_dark_color Default dark mode header color
 */
final readonly class BotAppSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\BotAppSettings
{
    use ConstructorTrait;

    public const TL = 'botAppSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $placeholder_path = null,
        public ?int $background_color = null,
        public ?int $background_dark_color = null,
        public ?int $header_color = null,
        public ?int $header_dark_color = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            placeholder_path: isset($data['placeholder_path']) ? (string) $data['placeholder_path'] : null,
            background_color: isset($data['background_color']) ? (int) $data['background_color'] : null,
            background_dark_color: isset($data['background_dark_color']) ? (int) $data['background_dark_color'] : null,
            header_color: isset($data['header_color']) ? (int) $data['header_color'] : null,
            header_dark_color: isset($data['header_dark_color']) ? (int) $data['header_dark_color'] : null,
        );
    }
}
