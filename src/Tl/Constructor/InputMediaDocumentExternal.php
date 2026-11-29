<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Document that will be downloaded by the telegram servers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaDocumentExternal.html
 *
 * @param string $url URL of the document
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param int|null $ttl_seconds Self-destruct time to live of document
 * @param Type\InputPhoto|null $video_cover Custom video cover.
 * @param int|null $video_timestamp Start playing the video at the specified timestamp (seconds).
 */
final readonly class InputMediaDocumentExternal implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaDocumentExternal';
    public const FLAG_TRUE = ['spoiler'];

    public function __construct(
        public string $url,
        public bool $spoiler = false,
        public ?int $ttl_seconds = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $video_cover = null,
        public ?int $video_timestamp = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            spoiler: (bool) ($data['spoiler'] ?? false),
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
            video_cover: isset($data['video_cover']) ? Hydrator::object($data['video_cover'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class) : null,
            video_timestamp: isset($data['video_timestamp']) ? (int) $data['video_timestamp'] : null,
        );
    }
}
