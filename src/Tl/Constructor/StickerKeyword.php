<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Keywords for a certain sticker
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stickerKeyword.html
 *
 * @param int $document_id Sticker ID
 * @param list<string> $keyword Keywords
 */
final readonly class StickerKeyword implements \Bazzastyle\BazzaUserBot\Tl\Type\StickerKeyword
{
    use ConstructorTrait;

    public const TL = 'stickerKeyword';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
        public array $keyword,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
            keyword: (array) Hydrator::deep($data['keyword'] ?? []),
        );
    }
}
