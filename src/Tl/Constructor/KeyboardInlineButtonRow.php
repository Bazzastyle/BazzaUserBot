<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * keyboardInlineButtonRow attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/keyboardInlineButtonRow.html
 *
 * @param list<Type\KeyboardInlineButton> $buttons
 */
final readonly class KeyboardInlineButtonRow implements \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardInlineButtonRow
{
    use ConstructorTrait;

    public const TL = 'keyboardInlineButtonRow';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $buttons,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            buttons: Hydrator::list($data['buttons'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardInlineButton::class),
        );
    }
}
