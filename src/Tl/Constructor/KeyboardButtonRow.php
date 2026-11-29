<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Inline keyboard row
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRow.html
 *
 * @param list<Type\KeyboardButton> $buttons Bot or inline keyboard buttons
 */
final readonly class KeyboardButtonRow implements \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButtonRow
{
    use ConstructorTrait;

    public const TL = 'keyboardButtonRow';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $buttons,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            buttons: Hydrator::list($data['buttons'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButton::class),
        );
    }
}
