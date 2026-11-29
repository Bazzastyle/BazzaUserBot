<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Pinned message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMessagePinned.html
 */
final readonly class InputMessagePinned implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMessage
{
    use ConstructorTrait;

    public const TL = 'inputMessagePinned';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
