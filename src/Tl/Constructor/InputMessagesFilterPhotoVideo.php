<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Filter for messages containing photos or videos.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterPhotoVideo.html
 */
final readonly class InputMessagesFilterPhotoVideo implements \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter
{
    use ConstructorTrait;

    public const TL = 'inputMessagesFilterPhotoVideo';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
