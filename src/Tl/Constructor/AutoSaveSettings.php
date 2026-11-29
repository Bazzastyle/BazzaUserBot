<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Media autosave settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/autoSaveSettings.html
 *
 * @param bool $photos Whether photos should be autosaved to the gallery.
 * @param bool $videos Whether videos should be autosaved to the gallery.
 * @param int|null $video_max_size If set, specifies a size limit for autosavable videos
 */
final readonly class AutoSaveSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings
{
    use ConstructorTrait;

    public const TL = 'autoSaveSettings';
    public const FLAG_TRUE = ['photos', 'videos'];

    public function __construct(
        public bool $photos = false,
        public bool $videos = false,
        public ?int $video_max_size = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photos: (bool) ($data['photos'] ?? false),
            videos: (bool) ($data['videos'] ?? false),
            video_max_size: isset($data['video_max_size']) ? (int) $data['video_max_size'] : null,
        );
    }
}
