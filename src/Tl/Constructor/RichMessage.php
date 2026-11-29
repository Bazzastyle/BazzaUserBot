<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * richMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/richMessage.html
 *
 * @param list<Type\PageBlock> $blocks
 * @param list<Type\Photo> $photos
 * @param list<Type\Document> $documents
 * @param bool $rtl
 * @param bool $part
 */
final readonly class RichMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage
{
    use ConstructorTrait;

    public const TL = 'richMessage';
    public const FLAG_TRUE = ['rtl', 'part'];

    public function __construct(
        public array $blocks,
        public array $photos,
        public array $documents,
        public bool $rtl = false,
        public bool $part = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            photos: Hydrator::list($data['photos'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            documents: Hydrator::list($data['documents'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            rtl: (bool) ($data['rtl'] ?? false),
            part: (bool) ($data['part'] ?? false),
        );
    }
}
