<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Forwarded document
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaDocument.html
 *
 * @param Type\InputDocument $id The document to be forwarded.
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param Type\InputPhoto|null $video_cover Custom video cover.
 * @param int|null $video_timestamp Start playing the video at the specified timestamp (seconds).
 * @param int|null $ttl_seconds Time to live of self-destructing document
 * @param string|null $query Text query or emoji that was used by the user to find this sticker or
 *     GIF: used to improve search result relevance.
 */
final readonly class InputMediaDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaDocument';
    public const FLAG_TRUE = ['spoiler'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $id,
        public bool $spoiler = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $video_cover = null,
        public ?int $video_timestamp = null,
        public ?int $ttl_seconds = null,
        public ?string $query = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
            spoiler: (bool) ($data['spoiler'] ?? false),
            video_cover: isset($data['video_cover']) ? Hydrator::object($data['video_cover'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class) : null,
            video_timestamp: isset($data['video_timestamp']) ? (int) $data['video_timestamp'] : null,
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
            query: isset($data['query']) ? (string) $data['query'] : null,
        );
    }
}
