<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A document with stickers attached
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickeredMediaDocument.html
 *
 * @param Type\InputDocument $id The document
 */
final readonly class InputStickeredMediaDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickeredMedia
{
    use ConstructorTrait;

    public const TL = 'inputStickeredMediaDocument';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
        );
    }
}
