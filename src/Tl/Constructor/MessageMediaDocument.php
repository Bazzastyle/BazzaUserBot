<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Document (video, audio, voice, sticker, any media type except photo)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaDocument.html
 *
 * @param bool $nopremium Whether this is a normal sticker, if not set this is a premium sticker and
 *     a premium sticker animation must be played.
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param bool $video Whether this is a video.
 * @param bool $round Whether this is a round video.
 * @param bool $voice Whether this is a voice message.
 * @param Type\Document|null $document Attached document
 * @param list<Type\Document>|null $alt_documents Videos only, contains alternative qualities of the
 *     video.
 * @param Type\Photo|null $video_cover Custom video cover.
 * @param int|null $video_timestamp Start playing the video at the specified timestamp (seconds).
 * @param int|null $ttl_seconds Time to live of self-destructing document
 */
final readonly class MessageMediaDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaDocument';
    public const FLAG_TRUE = ['nopremium', 'spoiler', 'video', 'round', 'voice'];

    public function __construct(
        public bool $nopremium = false,
        public bool $spoiler = false,
        public bool $video = false,
        public bool $round = false,
        public bool $voice = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
        public ?array $alt_documents = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $video_cover = null,
        public ?int $video_timestamp = null,
        public ?int $ttl_seconds = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nopremium: (bool) ($data['nopremium'] ?? false),
            spoiler: (bool) ($data['spoiler'] ?? false),
            video: (bool) ($data['video'] ?? false),
            round: (bool) ($data['round'] ?? false),
            voice: (bool) ($data['voice'] ?? false),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            alt_documents: isset($data['alt_documents']) ? Hydrator::list($data['alt_documents'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            video_cover: isset($data['video_cover']) ? Hydrator::object($data['video_cover'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            video_timestamp: isset($data['video_timestamp']) ? (int) $data['video_timestamp'] : null,
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
        );
    }
}
