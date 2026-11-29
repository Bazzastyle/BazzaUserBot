<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New photo that will be uploaded by the server using the specified URL
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaPhotoExternal.html
 *
 * @param string $url URL of the photo
 * @param bool $spoiler Whether this media should be hidden behind a spoiler warning
 * @param int|null $ttl_seconds Self-destruct time to live of photo
 */
final readonly class InputMediaPhotoExternal implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaPhotoExternal';
    public const FLAG_TRUE = ['spoiler'];

    public function __construct(
        public string $url,
        public bool $spoiler = false,
        public ?int $ttl_seconds = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            spoiler: (bool) ($data['spoiler'] ?? false),
            ttl_seconds: isset($data['ttl_seconds']) ? (int) $data['ttl_seconds'] : null,
        );
    }
}
