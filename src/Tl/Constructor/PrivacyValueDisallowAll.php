<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Disallow all users
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyValueDisallowAll.html
 */
final readonly class PrivacyValueDisallowAll implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule
{
    use ConstructorTrait;

    public const TL = 'privacyValueDisallowAll';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
