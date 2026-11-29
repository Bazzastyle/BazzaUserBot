<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Allow all contacts
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyValueAllowContacts.html
 */
final readonly class PrivacyValueAllowContacts implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyRule
{
    use ConstructorTrait;

    public const TL = 'privacyValueAllowContacts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
