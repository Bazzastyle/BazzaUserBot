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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaUploadedPhoto.html
 *
 * @param Type\InputFile $file The [uploaded file](https://core.telegram.org/api/files)
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param bool $live_photo
 * @param list<Type\InputDocument>|null $stickers Attached mask stickers
 * @param int|null $ttl_seconds Time to live in seconds of self-destructing photo
 * @param Type\InputDocument|null $video
 */
final readonly class InputMediaUploadedPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaUploadedPhoto';
    public const FLAG_TRUE = ['spoiler', 'live_photo'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputFile $file,
        public bool $spoiler = false,
        public bool $live_photo = false,
        public ?array $stickers = null,
        public ?int $ttl_seconds = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $video = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            file: Hydrator::object($data['file'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputFile::class),
            spoiler: (bool) ($data['spoiler'] ?? false),
            live_photo: (bool) ($data['live_photo'] ?? false),
            stickers: isset($data['stickers']) ? Hydrator::list($data['stickers'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
            video: isset($data['video']) ? Hydrator::object($data['video'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
        );
    }
}
