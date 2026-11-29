<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * webPageAttributeAiComposeTone attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeAiComposeTone.html
 *
 * @param int $emoji_id
 */
final readonly class WebPageAttributeAiComposeTone implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeAiComposeTone';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $emoji_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoji_id: (int) ($data['emoji_id'] ?? 0),
        );
    }
}
