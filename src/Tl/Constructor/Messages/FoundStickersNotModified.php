<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new stickers were found for the specified query
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.foundStickersNotModified.html
 *
 * @param int|null $next_offset Offset for [pagination](https://core.telegram.org/api/offsets)
 */
final readonly class FoundStickersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickers
{
    use ConstructorTrait;

    public const TL = 'messages.foundStickersNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            next_offset: isset($data['next_offset']) ? (int) $data['next_offset'] : null,
        );
    }
}
