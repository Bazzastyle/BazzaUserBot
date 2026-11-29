<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group profile photo.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatPhoto.html
 *
 * @param int $photo_id Photo ID
 * @param int $dc_id DC where this photo is stored
 * @param bool $has_video Whether the user has an animated profile picture
 * @param string|null $stripped_thumb [Stripped
 *     thumbnail](https://core.telegram.org/api/files#stripped-thumbnails)
 */
final readonly class ChatPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto
{
    use ConstructorTrait;

    public const TL = 'chatPhoto';
    public const FLAG_TRUE = ['has_video'];

    public function __construct(
        public int $photo_id,
        public int $dc_id,
        public bool $has_video = false,
        public ?string $stripped_thumb = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo_id: (int) ($data['photo_id'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            has_video: (bool) ($data['has_video'] ?? false),
            stripped_thumb: isset($data['stripped_thumb']) ? (string) $data['stripped_thumb'] : null,
        );
    }
}
