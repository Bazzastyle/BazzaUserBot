<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputAiComposeToneSingleUse attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputAiComposeToneSingleUse.html
 *
 * @param string $custom_prompt
 */
final readonly class InputAiComposeToneSingleUse implements \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone
{
    use ConstructorTrait;

    public const TL = 'inputAiComposeToneSingleUse';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $custom_prompt,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            custom_prompt: (string) ($data['custom_prompt'] ?? ''),
        );
    }
}
