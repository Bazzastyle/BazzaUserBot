<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inlineButtonTypeGame attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineButtonTypeGame.html
 */
final readonly class InlineButtonTypeGame implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inlineButtonTypeGame';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
