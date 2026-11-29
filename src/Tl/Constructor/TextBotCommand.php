<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * textBotCommand attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textBotCommand.html
 *
 * @param Type\RichText $text
 */
final readonly class TextBotCommand implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textBotCommand';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
        );
    }
}
