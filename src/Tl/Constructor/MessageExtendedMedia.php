<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Already purchased paid media, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageExtendedMedia.html
 *
 * @param Type\MessageMedia $media The media we purchased.
 */
final readonly class MessageExtendedMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia
{
    use ConstructorTrait;

    public const TL = 'messageExtendedMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class),
        );
    }
}
