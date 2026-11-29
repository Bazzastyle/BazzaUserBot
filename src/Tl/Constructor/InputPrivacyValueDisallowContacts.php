<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Disallow only contacts
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyValueDisallowContacts.html
 */
final readonly class InputPrivacyValueDisallowContacts implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyRule
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyValueDisallowContacts';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
