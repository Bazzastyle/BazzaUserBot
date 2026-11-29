<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Group photo is not set.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatPhotoEmpty.html
 */
final readonly class ChatPhotoEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto
{
    use ConstructorTrait;

    public const TL = 'chatPhotoEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
