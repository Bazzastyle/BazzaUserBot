<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new recent sticker was found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.recentStickersNotModified.html
 */
final readonly class RecentStickersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\RecentStickers
{
    use ConstructorTrait;

    public const TL = 'messages.recentStickersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
