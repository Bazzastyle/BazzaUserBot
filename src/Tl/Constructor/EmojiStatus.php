<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An emoji status
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiStatus.html
 *
 * @param int $document_id [Custom emoji document ID](https://core.telegram.org/api/custom-emoji)
 * @param int|null $until If set, the emoji status will be active until the specified unixtime.
 */
final readonly class EmojiStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus
{
    use ConstructorTrait;

    public const TL = 'emojiStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
        public ?int $until = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
            until: isset($data['until']) ? (int) $data['until'] : null,
        );
    }
}
