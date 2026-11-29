<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether we can see the last online timestamp of this user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyStatusTimestamp.html
 */
final readonly class PrivacyKeyStatusTimestamp implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey
{
    use ConstructorTrait;

    public const TL = 'privacyKeyStatusTimestamp';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
