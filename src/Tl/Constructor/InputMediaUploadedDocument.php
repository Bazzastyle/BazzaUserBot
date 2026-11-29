<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New document
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaUploadedDocument.html
 *
 * @param Type\InputFile $file The [uploaded file](https://core.telegram.org/api/files)
 * @param string $mime_type MIME type of document
 * @param list<Type\DocumentAttribute> $attributes Attributes that specify the type of the document
 *     (video, audio, voice, sticker, etc.)
 * @param bool $nosound_video Whether to send the file as a video even if it doesn't have an audio
 *     track (i.e. if set, the
 *     [documentAttributeAnimated](https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeAnimated.html)
 *     attribute will **not** be set even for videos without audio)
 * @param bool $force_file Force the media file to be uploaded as document
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param Type\InputFile|null $thumb Thumbnail of the document, uploaded as for the file
 * @param list<Type\InputDocument>|null $stickers Attached stickers
 * @param Type\InputPhoto|null $video_cover Start playing the video at the specified timestamp
 *     (seconds).
 * @param int|null $video_timestamp Start playing the video at the specified timestamp (seconds).
 * @param int|null $ttl_seconds Time to live in seconds of self-destructing document
 */
final readonly class InputMediaUploadedDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaUploadedDocument';
    public const FLAG_TRUE = ['nosound_video', 'force_file', 'spoiler'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputFile $file,
        public string $mime_type,
        public array $attributes,
        public bool $nosound_video = false,
        public bool $force_file = false,
        public bool $spoiler = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputFile $thumb = null,
        public ?array $stickers = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $video_cover = null,
        public ?int $video_timestamp = null,
        public ?int $ttl_seconds = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            file: Hydrator::object($data['file'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputFile::class),
            mime_type: (string) ($data['mime_type'] ?? ''),
            attributes: Hydrator::list($data['attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute::class),
            nosound_video: (bool) ($data['nosound_video'] ?? false),
            force_file: (bool) ($data['force_file'] ?? false),
            spoiler: (bool) ($data['spoiler'] ?? false),
            thumb: isset($data['thumb']) ? Hydrator::object($data['thumb'], \Bazzastyle\BazzaUserBot\Tl\Type\InputFile::class) : null,
            stickers: isset($data['stickers']) ? Hydrator::list($data['stickers'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
            video_cover: isset($data['video_cover']) ? Hydrator::object($data['video_cover'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class) : null,
            video_timestamp: isset($data['video_timestamp']) ? (int) $data['video_timestamp'] : null,
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
        );
    }
}
