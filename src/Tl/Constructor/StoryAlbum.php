<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a story album ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyAlbum.html
 *
 * @param int $album_id ID of the album.
 * @param string $title Name of the album.
 * @param Type\Photo|null $icon_photo Photo from the first story of the album, if it's a photo.
 * @param Type\Document|null $icon_video Video from the first story of the album, if it's a video.
 */
final readonly class StoryAlbum implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryAlbum
{
    use ConstructorTrait;

    public const TL = 'storyAlbum';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $album_id,
        public string $title,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $icon_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $icon_video = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            album_id: (int) ($data['album_id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            icon_photo: isset($data['icon_photo']) ? Hydrator::object($data['icon_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            icon_video: isset($data['icon_video']) ? Hydrator::object($data['icon_video'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
