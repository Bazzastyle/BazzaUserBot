<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Attached photo.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaPhoto.html
 *
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param bool $live_photo
 * @param Type\Photo|null $photo Photo
 * @param int|null $ttl_seconds Time to live in seconds of self-destructing photo
 * @param Type\Document|null $video
 */
final readonly class MessageMediaPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaPhoto';
    public const FLAG_TRUE = ['spoiler', 'live_photo'];

    public function __construct(
        public bool $spoiler = false,
        public bool $live_photo = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
        public ?int $ttl_seconds = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $video = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            spoiler: (bool) ($data['spoiler'] ?? false),
            live_photo: (bool) ($data['live_photo'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
            video: isset($data['video']) ? Hydrator::object($data['video'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
