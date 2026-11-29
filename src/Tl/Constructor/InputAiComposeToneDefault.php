<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputAiComposeToneDefault attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputAiComposeToneDefault.html
 *
 * @param string $tone
 */
final readonly class InputAiComposeToneDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone
{
    use ConstructorTrait;

    public const TL = 'inputAiComposeToneDefault';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $tone,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            tone: (string) ($data['tone'] ?? ''),
        );
    }
}
