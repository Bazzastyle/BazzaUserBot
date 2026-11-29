<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the shared links tab of a profile page.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/profileTabLinks.html
 */
final readonly class ProfileTabLinks implements \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab
{
    use ConstructorTrait;

    public const TL = 'profileTabLinks';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
