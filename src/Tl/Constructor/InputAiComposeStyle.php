<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputAiComposeStyle attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputAiComposeStyle.html
 *
 * @param bool $emojify
 * @param bool $proofread
 * @param Type\InputAiComposeTone|null $tone
 * @param string|null $to_lang
 */
final readonly class InputAiComposeStyle implements \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle
{
    use ConstructorTrait;

    public const TL = 'inputAiComposeStyle';
    public const FLAG_TRUE = ['emojify', 'proofread'];

    public function __construct(
        public bool $emojify = false,
        public bool $proofread = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone $tone = null,
        public ?string $to_lang = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emojify: (bool) ($data['emojify'] ?? false),
            proofread: (bool) ($data['proofread'] ?? false),
            tone: isset($data['tone']) ? Hydrator::object($data['tone'], \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone::class) : null,
            to_lang: isset($data['to_lang']) ? (string) $data['to_lang'] : null,
        );
    }
}
