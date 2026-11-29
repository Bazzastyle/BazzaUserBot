<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a Main Mini App preview media, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botPreviewMedia.html
 *
 * @param int $date When was this media last updated.
 * @param Type\MessageMedia $media The actual photo/video.
 */
final readonly class BotPreviewMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia
{
    use ConstructorTrait;

    public const TL = 'botPreviewMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class),
        );
    }
}
