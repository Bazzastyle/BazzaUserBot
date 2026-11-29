<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputRichFileDocument attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputRichFileDocument.html
 *
 * @param string $id
 * @param Type\InputDocument $document
 */
final readonly class InputRichFileDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputRichFile
{
    use ConstructorTrait;

    public const TL = 'inputRichFileDocument';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $document,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
        );
    }
}
