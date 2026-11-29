<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Profile photo has not been set, or was hidden.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userProfilePhotoEmpty.html
 */
final readonly class UserProfilePhotoEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\UserProfilePhoto
{
    use ConstructorTrait;

    public const TL = 'userProfilePhotoEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
