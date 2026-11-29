<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether received gifts will be automatically displayed on our profile
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyStarGiftsAutoSave.html
 */
final readonly class PrivacyKeyStarGiftsAutoSave implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey
{
    use ConstructorTrait;

    public const TL = 'privacyKeyStarGiftsAutoSave';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
