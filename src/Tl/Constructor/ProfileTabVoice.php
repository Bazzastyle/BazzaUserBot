<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the voice messages tab of a profile page.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/profileTabVoice.html
 */
final readonly class ProfileTabVoice implements \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab
{
    use ConstructorTrait;

    public const TL = 'profileTabVoice';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
