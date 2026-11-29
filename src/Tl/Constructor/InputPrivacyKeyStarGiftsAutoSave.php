<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether received gifts will be automatically displayed on our profile
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyStarGiftsAutoSave.html
 */
final readonly class InputPrivacyKeyStarGiftsAutoSave implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyKey
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyKeyStarGiftsAutoSave';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
