<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Photo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photo.html
 *
 * @param int $id ID
 * @param int $access_hash Access hash
 * @param string $file_reference [file reference](https://core.telegram.org/api/file-references)
 * @param int $date Date of upload
 * @param list<Type\PhotoSize> $sizes Available sizes for download
 * @param int $dc_id DC ID to use for download
 * @param bool $has_stickers Whether the photo has mask stickers attached to it
 * @param list<Type\VideoSize>|null $video_sizes [For animated
 *     profiles](https://core.telegram.org/api/files#animated-profile-pictures),
 *     the MPEG4 videos
 */
final readonly class Photo implements \Bazzastyle\BazzaUserBot\Tl\Type\Photo
{
    use ConstructorTrait;

    public const TL = 'photo';
    public const FLAG_TRUE = ['has_stickers'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $file_reference,
        public int $date,
        public array $sizes,
        public int $dc_id,
        public bool $has_stickers = false,
        public ?array $video_sizes = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            sizes: Hydrator::list($data['sizes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize::class),
            dc_id: (int) ($data['dc_id'] ?? 0),
            has_stickers: (bool) ($data['has_stickers'] ?? false),
            video_sizes: isset($data['video_sizes']) ? Hydrator::list($data['video_sizes'], \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize::class) : null,
        );
    }
}
