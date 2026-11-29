<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the gifts tab of a profile page.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/profileTabGifts.html
 */
final readonly class ProfileTabGifts implements \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab
{
    use ConstructorTrait;

    public const TL = 'profileTabGifts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
