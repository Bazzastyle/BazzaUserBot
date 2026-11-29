<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether the profile picture of the user is visible
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyProfilePhoto.html
 */
final readonly class PrivacyKeyProfilePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey
{
    use ConstructorTrait;

    public const TL = 'privacyKeyProfilePhoto';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
