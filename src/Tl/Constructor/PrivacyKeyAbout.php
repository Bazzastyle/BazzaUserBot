<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether people can see your bio
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyAbout.html
 */
final readonly class PrivacyKeyAbout implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey
{
    use ConstructorTrait;

    public const TL = 'privacyKeyAbout';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
