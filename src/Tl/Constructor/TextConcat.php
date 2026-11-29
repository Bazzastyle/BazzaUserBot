<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Concatenation of rich texts
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textConcat.html
 *
 * @param list<Type\RichText> $texts Concatenated rich texts
 */
final readonly class TextConcat implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textConcat';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $texts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            texts: Hydrator::list($data['texts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
        );
    }
}
