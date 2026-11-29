<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether people can add you to their contact list by your phone number
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyAddedByPhone.html
 */
final readonly class InputPrivacyKeyAddedByPhone implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyKey
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyKeyAddedByPhone';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
