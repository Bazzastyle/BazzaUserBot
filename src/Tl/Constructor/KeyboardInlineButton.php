<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * keyboardInlineButton attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/keyboardInlineButton.html
 *
 * @param string $text
 * @param Type\InlineButtonType $type
 * @param Type\KeyboardButtonStyle|null $style
 */
final readonly class KeyboardInlineButton implements \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardInlineButton
{
    use ConstructorTrait;

    public const TL = 'keyboardInlineButton';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType $type,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButtonStyle $style = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType::class),
            style: isset($data['style']) ? Hydrator::object($data['style'], \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButtonStyle::class) : null,
        );
    }
}
