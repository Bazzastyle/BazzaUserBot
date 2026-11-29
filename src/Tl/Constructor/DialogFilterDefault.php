<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used only when reordering folders to indicate the default (all chats) folder.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogFilterDefault.html
 */
final readonly class DialogFilterDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter
{
    use ConstructorTrait;

    public const TL = 'dialogFilterDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
