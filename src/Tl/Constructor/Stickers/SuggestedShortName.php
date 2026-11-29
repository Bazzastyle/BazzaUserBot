<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stickers;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A suggested short name for a stickerpack
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickers.suggestedShortName.html
 *
 * @param string $short_name Suggested short name
 */
final readonly class SuggestedShortName implements \Bazzastyle\BazzaUserBot\Tl\Type\Stickers\SuggestedShortName
{
    use ConstructorTrait;

    public const TL = 'stickers.suggestedShortName';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $short_name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            short_name: (string) ($data['short_name'] ?? ''),
        );
    }
}
