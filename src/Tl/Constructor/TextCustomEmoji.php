<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * textCustomEmoji attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textCustomEmoji.html
 *
 * @param int $document_id
 * @param string $alt
 */
final readonly class TextCustomEmoji implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textCustomEmoji';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
        public string $alt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
            alt: (string) ($data['alt'] ?? ''),
        );
    }
}
